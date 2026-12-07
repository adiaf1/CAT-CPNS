<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    /**
     * Option labels for each question.
     *
     * @var list<string>
     */
    protected const OPTION_LABELS = ['A', 'B', 'C', 'D', 'E'];

    /**
     * Daftar soal dengan filter kategori, pencarian teks, pagination, badge status.
     */
    public function index(Request $request): View
    {
        $query = Question::query()->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('search')) {
            $query->where('question_text', 'like', '%'.$request->string('search').'%');
        }

        $questions = $query->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.questions.index', [
            'questions' => $questions,
            'categories' => Category::orderBy('code')->get(),
            'selectedCategoryId' => $request->input('category_id'),
            'search' => $request->input('search'),
        ]);
    }

    /**
     * Form tambah soal.
     */
    public function create(): View
    {
        return view('admin.questions.create', [
            'categories' => Category::orderBy('code')->get(),
            'optionLabels' => self::OPTION_LABELS,
        ]);
    }

    /**
     * Simpan soal + 5 opsi dalam satu transaksi.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($request, $data): void {
            $imagePath = null;

            if ($request->hasFile('image_path')) {
                $imagePath = $request->file('image_path')->store('questions', 'public');
            }

            $question = Question::create([
                'category_id' => $data['category_id'],
                'question_text' => $data['question_text'],
                'image_path' => $imagePath,
                'explanation' => $data['explanation'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncOptions($request, $question);
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    /**
     * Form edit soal.
     */
    public function edit(Question $question): View
    {
        $question->load('options');

        return view('admin.questions.edit', [
            'question' => $question,
            'categories' => Category::orderBy('code')->get(),
            'optionLabels' => self::OPTION_LABELS,
        ]);
    }

    /**
     * Perbarui soal + 5 opsi dalam satu transaksi; bersihkan gambar lama.
     */
    public function update(Request $request, Question $question): RedirectResponse
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($request, $data, $question): void {
            // Gambar soal: hapus lama jika diganti dengan baru atau dibuang.
            $imagePath = $question->image_path;

            if ($request->hasFile('image_path')) {
                $this->deleteStoredImage($imagePath);
                $imagePath = $request->file('image_path')->store('questions', 'public');
            } elseif ($request->boolean('remove_image')) {
                $this->deleteStoredImage($imagePath);
                $imagePath = null;
            }

            $question->update([
                'category_id' => $data['category_id'],
                'question_text' => $data['question_text'],
                'image_path' => $imagePath,
                'explanation' => $data['explanation'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncOptions($request, $question);
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal berhasil diperbarui.');
    }

    /**
     * Hapus soal + opsi + file gambar.
     */
    public function destroy(Question $question): RedirectResponse
    {
        $question->load('options');

        DB::transaction(function () use ($question): void {
            $this->deleteStoredImage($question->image_path);

            foreach ($question->options as $option) {
                $this->deleteStoredImage($option->image_path);
            }

            $question->delete(); // opsi kaskade di level DB
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal berhasil dihapus.');
    }

    /**
     * Aturan validasi soal + 5 opsi.
     *
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $rules = [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'question_text' => ['required', 'string'],
            'image_path' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'explanation' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'options' => ['required', 'array', 'size:5'],
        ];

        foreach (self::OPTION_LABELS as $label) {
            $rules["options.$label.option_text"] = ['nullable', 'string'];
            $rules["options.$label.image_path"] = ['nullable', 'image', 'max:2048'];
            $rules["options.$label.score"] = ['required', 'integer', 'min:0', 'max:5'];
            $rules["options.$label.remove_image"] = ['nullable', 'boolean'];
        }

        return $rules;
    }

    /**
     * Sinkronkan 5 opsi (A-E): teks, skor, gambar; bersihkan gambar opsi lama.
     */
    protected function syncOptions(Request $request, Question $question): void
    {
        foreach (self::OPTION_LABELS as $label) {
            /** @var Option|null $option */
            $option = $question->options()->where('option_label', $label)->first();

            $optionText = $request->input("options.$label.option_text");
            $score = (int) $request->input("options.$label.score", 0);
            $newImage = $request->file("options.$label.image_path");

            $imagePath = $option?->image_path;

            if ($newImage) {
                $this->deleteStoredImage($imagePath);
                $imagePath = $newImage->store('options', 'public');
            } elseif ($request->boolean("options.$label.remove_image")) {
                $this->deleteStoredImage($imagePath);
                $imagePath = null;
            }

            if ($option) {
                $option->update([
                    'option_text' => $optionText,
                    'image_path' => $imagePath,
                    'score' => $score,
                ]);
            } else {
                $question->options()->create([
                    'option_label' => $label,
                    'option_text' => $optionText,
                    'image_path' => $imagePath,
                    'score' => $score,
                ]);
            }
        }
    }

    /**
     * Hapus file dari disk public jika ada.
     */
    protected function deleteStoredImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
