<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Option;
use App\Models\Question;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    /**
     * Masuk halaman ujian -> lanjutkan ke soal pertama.
     */
    public function show(Request $request, Exam $exam): RedirectResponse
    {
        abort_unless($exam->is_active, 404);

        return redirect()->route('peserta.exams.question', ['exam' => $exam, 'question' => 1]);
    }

    /**
     * Halaman satu soal per halaman + navigasi status jawaban + auto-save.
     */
    public function question(Request $request, Exam $exam, int $question): View
    {
        abort_unless($exam->is_active, 404);

        /** @var User $user */
        $user = $request->user();

        $attempt = $this->findOrCreateAttempt($user, $exam);
        $questions = $this->questionsForAttempt($attempt);

        $totalQuestions = $questions->count();
        $questionNumber = $question;

        abort_if($questionNumber < 1 || $questionNumber > $totalQuestions, 404);

        $currentQuestion = $questions->get($questionNumber - 1);

        $attemptAnswers = $attempt->attemptAnswers()->get();
        $answerMap = $attemptAnswers->keyBy('question_id');
        $currentAnswer = $answerMap->get($currentQuestion->id);

        $answeredQuestionIds = $attemptAnswers
            ->whereNotNull('option_id')
            ->pluck('question_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        return view('peserta.exams.take', [
            'exam' => $exam,
            'attempt' => $attempt,
            'questions' => $questions,
            'currentQuestion' => $currentQuestion,
            'currentAnswer' => $currentAnswer,
            'questionNumber' => $questionNumber,
            'totalQuestions' => $totalQuestions,
            'answeredQuestionIds' => $answeredQuestionIds,
            'answeredCount' => $answeredQuestionIds->count(),
        ]);
    }

    /**
     * Auto-save jawaban satu soal (opsi + ragu-ragu) + status per halaman.
     */
    public function saveAnswer(Request $request, Exam $exam): JsonResponse
    {
        abort_unless($exam->is_active, 404);

        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'option_id' => ['nullable', 'integer', 'exists:options,id'],
            'is_doubtful' => ['sometimes', 'boolean'],
        ]);

        $questionId = (int) $validated['question_id'];
        $optionId = isset($validated['option_id']) ? (int) $validated['option_id'] : null;

        $attempt = $this->findOrCreateAttempt($user, $exam);

        $attemptAnswer = $attempt->attemptAnswers()
            ->where('question_id', $questionId)
            ->firstOrFail();

        $option = null;

        if ($optionId) {
            $option = Option::query()
                ->where('id', $optionId)
                ->where('question_id', $questionId)
                ->first();

            if (! $option) {
                throw ValidationException::withMessages([
                    'option_id' => 'Opsi tidak sesuai dengan soal ini.',
                ]);
            }
        }

        $update = [
            'is_doubtful' => $request->boolean('is_doubtful'),
        ];

        // Ketika opsi dipilih, simpan pilihan + skor; toggle ragu tidak menghapus jawaban.
        if ($option) {
            $update['option_id'] = $option->id;
            $update['score'] = $option->score;
        }

        $attemptAnswer->update($update);

        $answeredQuestionIds = $attempt->attemptAnswers()
            ->whereNotNull('option_id')
            ->pluck('question_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        return response()->json([
            'saved' => true,
            'question_id' => $questionId,
            'option_id' => $attemptAnswer->refresh()->option_id,
            'is_doubtful' => $attemptAnswer->is_doubtful,
            'answered_question_ids' => $answeredQuestionIds,
            'answered_count' => $answeredQuestionIds->count(),
            'total' => $attempt->attemptAnswers()->count(),
        ]);
    }

    /**
     * Selesaikan attempt + hitung skor. Jawaban sudah tersimpan auto-save per soal.
     */
    public function submit(Request $request, Exam $exam): RedirectResponse
    {
        abort_unless($exam->is_active, 404);

        /** @var User $user */
        $user = $request->user();

        DB::transaction(function () use ($user, $exam): void {
            $attempt = ExamAttempt::query()
                ->where('user_id', $user->id)
                ->where('exam_id', $exam->id)
                ->where('status', 'in_progress')
                ->latest('id')
                ->first();

            if (! $attempt) {
                return;
            }

            $scoreBreakdown = $this->scoreBreakdown($attempt);

            $attempt->update([
                'finished_at' => now(),
                'status' => 'completed',
                'total_score' => array_sum($scoreBreakdown),
                'score_breakdown' => $scoreBreakdown,
                'is_passed' => $this->isPassed($scoreBreakdown),
            ]);
        });

        return redirect()->route('peserta.dashboard')
            ->with('success', 'Soal selesai dikerjakan. Jawaban Anda sudah disimpan.');
    }

    /**
     * Ambil attempt in_progress yang ada atau buat baru + isi attempt_answers.
     */
    protected function findOrCreateAttempt(User $user, Exam $exam): ExamAttempt
    {
        $existing = ExamAttempt::query()
            ->where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->where('status', 'in_progress')
            ->with('attemptAnswers')
            ->latest('id')
            ->first();

        if ($existing && $existing->attemptAnswers->isNotEmpty()) {
            return $existing;
        }

        return DB::transaction(function () use ($user, $exam, $existing): ExamAttempt {
            $attempt = $existing ?: ExamAttempt::create([
                'user_id' => $user->id,
                'exam_id' => $exam->id,
                'started_at' => now(),
                'ends_at' => now()->addMinutes($exam->duration_minutes),
                'finished_at' => null,
                'status' => 'in_progress',
                'total_score' => 0,
                'score_breakdown' => null,
                'is_passed' => false,
            ]);

            if ($attempt->attemptAnswers()->count() === 0) {
                $questionIds = $this->pickQuestionIds($exam);

                foreach (array_values($questionIds) as $index => $questionId) {
                    $attempt->attemptAnswers()->create([
                        'question_id' => $questionId,
                        'option_id' => null,
                        'question_order' => $index + 1,
                        'is_doubtful' => false,
                        'score' => 0,
                    ]);
                }
            }

            return $attempt->load('attemptAnswers');
        });
    }

    /**
     * Pilih soal aktif per komposisi kategori (question_count), secara acak.
     *
     * @return list<int>
     */
    protected function pickQuestionIds(Exam $exam): array
    {
        $exam->loadMissing('examCompositions');

        $questionIds = [];

        foreach ($exam->examCompositions as $composition) {
            $ids = Question::query()
                ->where('category_id', $composition->category_id)
                ->where('is_active', true)
                ->get(['id'])
                ->pluck('id')
                ->all();

            shuffle($ids);

            $count = min((int) $composition->question_count, count($ids));
            $questionIds = array_merge($questionIds, array_slice($ids, 0, $count));
        }

        // Fallback: pakai semua soal aktif bila komposisi kosong.
        if ($questionIds === []) {
            $questionIds = Question::query()
                ->where('is_active', true)
                ->get(['id'])
                ->pluck('id')
                ->all();
        }

        return array_map('intval', $questionIds);
    }

    /**
     * Soal attempt diurutkan sesuai question_order + opsi A-E.
     *
     * @return Collection<int, Question>
     */
    protected function questionsForAttempt(ExamAttempt $attempt)
    {
        $answers = $attempt->attemptAnswers()->orderBy('question_order')->get();

        $questionsById = Question::query()
            ->with(['options' => fn ($q) => $q->orderBy('option_label'), 'category'])
            ->whereIn('id', $answers->pluck('question_id'))
            ->get()
            ->keyBy('id');

        return $answers
            ->map(fn ($answer) => $questionsById->get($answer->question_id))
            ->filter()
            ->values();
    }

    /**
     * Skor per kategori (kode kategori => total skor).
     *
     * @return array<string, int>
     */
    protected function scoreBreakdown(ExamAttempt $attempt): array
    {
        $breakdown = [];

        $attemptAnswers = $attempt->attemptAnswers()
            ->with('question.category')
            ->get();

        foreach ($attemptAnswers as $attemptAnswer) {
            $code = $attemptAnswer->question->category->code ?? 'UNKNOWN';
            $breakdown[$code] = ($breakdown[$code] ?? 0) + (int) $attemptAnswer->score;
        }

        ksort($breakdown);

        return $breakdown;
    }

    /**
     * Lolos bila skor tiap kategori mencapai passing_grade.
     *
     * @param  array<string, int>  $scoreBreakdown
     */
    protected function isPassed(array $scoreBreakdown): bool
    {
        $categories = Category::query()->get();

        if ($categories->isEmpty()) {
            return false;
        }

        foreach ($categories as $category) {
            if (($scoreBreakdown[$category->code] ?? 0) < $category->passing_grade) {
                return false;
            }
        }

        return true;
    }
}
