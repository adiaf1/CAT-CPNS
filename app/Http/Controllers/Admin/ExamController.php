<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exam;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    /**
     * Daftar paket ujian.
     */
    public function index(): View
    {
        return view('admin.exams.index', [
            'exams' => Exam::withCount('examCompositions')->orderByDesc('id')->get(),
        ]);
    }

    /**
     * Form tambah paket ujian + komposisi.
     */
    public function create(): View
    {
        return view('admin.exams.create', [
            'categories' => $this->categoriesWithActiveCounts(),
            'existingCompositions' => [],
        ]);
    }

    /**
     * Simpan paket ujian + komposisi dalam satu transaksi.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $this->assertCompositionWithinAvailable($request);

        DB::transaction(function () use ($request, $data): void {
            $exam = Exam::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'duration_minutes' => $data['duration_minutes'],
                'session_pin' => $data['session_pin'] ?? null,
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncCompositions($exam, $request);
        });

        return redirect()->route('admin.exams.index')
            ->with('success', 'Paket ujian berhasil ditambahkan.');
    }

    /**
     * Form edit paket ujian + komposisi.
     */
    public function edit(Exam $exam): View
    {
        $exam->load('examCompositions');

        $existing = $exam->examCompositions
            ->mapWithKeys(fn ($c) => [$c->category_id => $c->question_count])
            ->toArray();

        return view('admin.exams.edit', [
            'exam' => $exam,
            'categories' => $this->categoriesWithActiveCounts(),
            'existingCompositions' => $existing,
        ]);
    }

    /**
     * Perbarui paket ujian + komposisi dalam satu transaksi.
     */
    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $data = $request->validate($this->rules($exam));
        $this->assertCompositionWithinAvailable($request);

        DB::transaction(function () use ($request, $data, $exam): void {
            $exam->update([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'duration_minutes' => $data['duration_minutes'],
                'session_pin' => $data['session_pin'] ?? null,
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncCompositions($exam, $request);
        });

        return redirect()->route('admin.exams.index')
            ->with('success', 'Paket ujian berhasil diperbarui.');
    }

    /**
     * Hapus paket ujian (komposisi & attempt kaskade di level DB).
     */
    public function destroy(Exam $exam): RedirectResponse
    {
        $exam->delete();

        return redirect()->route('admin.exams.index')
            ->with('success', 'Paket ujian berhasil dihapus.');
    }

    /**
     * Generate PIN sesi acak 6 karakter huruf kapital & angka.
     */
    public function generatePin(): JsonResponse
    {
        return response()->json(['session_pin' => $this->randomPin()]);
    }

    /**
     * Aturan validasi paket ujian + komposisi.
     *
     * @return array<string, mixed>
     */
    protected function rules(?Exam $exam = null): array
    {
        $sessionPin = ['nullable', 'string', 'max:10'];

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'session_pin' => $sessionPin,
            'start_time' => ['nullable', 'date'],
            'end_time' => ['nullable', 'date', 'after_or_equal:start_time'],
            'is_active' => ['nullable', 'boolean'],
            'compositions' => ['nullable', 'array'],
            'compositions.*.question_count' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * Validasi backend: question_count tidak boleh melebihi soal aktif di kategori.
     *
     * @throws ValidationException
     */
    protected function assertCompositionWithinAvailable(Request $request): void
    {
        $available = $this->activeCountsByCategory();

        $messages = [];

        foreach ($request->input('compositions', []) as $categoryId => $payload) {
            $count = (int) ($payload['question_count'] ?? 0);

            if ($count <= 0) {
                continue;
            }

            $categoryId = (int) $categoryId;
            $max = $available[$categoryId] ?? 0;

            if ($count > $max) {
                $messages["compositions.$categoryId.question_count"] =
                    "Jumlah soal untuk kategori ini tidak boleh melebihi $max soal aktif yang tersedia.";
            }
        }

        if ($messages !== []) {
            throw ValidationException::withMessages($messages);
        }
    }

    /**
     * Sinkronkan komposisi ujian (hanya kategori dengan question_count > 0).
     */
    protected function syncCompositions(Exam $exam, Request $request): void
    {
        $exam->examCompositions()->delete();

        foreach ($request->input('compositions', []) as $categoryId => $payload) {
            $count = (int) ($payload['question_count'] ?? 0);

            if ($count <= 0) {
                continue;
            }

            $exam->examCompositions()->create([
                'category_id' => (int) $categoryId,
                'question_count' => $count,
            ]);
        }
    }

    /**
     * Semua kategori + jumlah soal aktif tersedia di bank soal.
     *
     * @return Collection<int, Category>
     */
    protected function categoriesWithActiveCounts()
    {
        return Category::orderBy('code')
            ->withCount(['questions as active_questions_count' => fn ($q) => $q->where('is_active', true)])
            ->get();
    }

    /**
     * Peta category_id => jumlah soal aktif.
     *
     * @return array<int, int>
     */
    protected function activeCountsByCategory(): array
    {
        return Category::query()
            ->withCount(['questions as active_questions_count' => fn ($q) => $q->where('is_active', true)])
            ->get()
            ->mapWithKeys(fn ($c) => [$c->id => (int) $c->active_questions_count])
            ->toArray();
    }

    /**
     * PIN acak 6 karakter huruf kapital & angka.
     */
    protected function randomPin(): string
    {
        $pool = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $max = strlen($pool) - 1;
        $pin = '';

        for ($i = 0; $i < 6; $i++) {
            $pin .= $pool[random_int(0, $max)];
        }

        return $pin;
    }
}
