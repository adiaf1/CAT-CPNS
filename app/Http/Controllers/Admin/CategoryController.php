<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Daftar kategori (tabel + modal Sneat pada satu halaman).
     */
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::orderBy('code')->get(),
        ]);
    }

    /**
     * Simpan kategori baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Perbarui kategori.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate($this->rules($category));

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori (kaskade soal & opsi di level DB; bersihkan file gambar).
     */
    public function destroy(Category $category): RedirectResponse
    {
        DB::transaction(function () use ($category): void {
            foreach ($category->questions as $question) {
                $this->deleteStoredImage($question->image_path);

                foreach ($question->options as $option) {
                    $this->deleteStoredImage($option->image_path);
                }
            }

            $category->delete();
        });

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Aturan validasi kategori.
     *
     * @return array<string, mixed>
     */
    protected function rules(?Category $category = null): array
    {
        $codeRule = Rule::unique('categories', 'code');

        if ($category) {
            $codeRule->ignore($category->id);
        }

        return [
            'code' => ['required', 'string', 'max:10', $codeRule],
            'name' => ['required', 'string', 'max:255'],
            'passing_grade' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Hapus file gambar dari disk public jika ada.
     */
    protected function deleteStoredImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
