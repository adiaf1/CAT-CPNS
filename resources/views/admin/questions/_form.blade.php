@php
    $question = $question ?? null;
    $isEdit = $question !== null;
@endphp

<div class="mb-3">
    <label class="form-label">Kategori <span class="text-danger">*</span></label>
    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $question->category_id ?? '') == $category->id)>
                {{ $category->code }} - {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Teks Soal <span class="text-danger">*</span></label>
    <textarea name="question_text" class="form-control @error('question_text') is-invalid @enderror" rows="4"
        required>{{ old('question_text', $question->question_text ?? '') }}</textarea>
    @error('question_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Gambar Soal (opsional, maks 2MB)</label>
    <input type="file" name="image_path" class="form-control @error('image_path') is-invalid @enderror" accept="image/*">
    @error('image_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($isEdit && $question->image_path)
        <div class="mt-2">
            <img src="{{ asset('storage/'.$question->image_path) }}" alt="Gambar soal" class="img-thumbnail" style="max-height:160px;">
            <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeQuestionImage">
                <label class="form-check-label" for="removeQuestionImage">Hapus gambar saat ini</label>
            </div>
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Penjelasan / Kunci (opsional)</label>
    <textarea name="explanation" class="form-control @error('explanation') is-invalid @enderror" rows="3">{{ old('explanation', $question->explanation ?? '') }}</textarea>
    @error('explanation')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
            @checked(old('is_active', $question->is_active ?? true))>
        <label class="form-check-label" for="isActive">Aktif</label>
    </div>
</div>

<hr>

<h5 class="mb-3">5 Opsi Jawaban</h5>
<p class="text-muted">Setiap opsi punya teks, gambar opsional (figural), dan skor 0–5. (TWK/TIU: 5 &amp; 0; TKP: 1–5)</p>

@foreach ($optionLabels as $label)
    @php($option = $isEdit ? $question->options->firstWhere('option_label', $label) : null)
    <div class="card mb-3">
        <div class="card-body">
            <h6 class="mb-3">Opsi {{ $label }}</h6>

            <div class="mb-3">
                <label class="form-label">Teks Opsi</label>
                <input type="text" name="options[{{ $label }}][option_text]"
                    class="form-control @error('options.'.$label.'.option_text') is-invalid @enderror"
                    value="{{ old('options.'.$label.'.option_text', $option->option_text ?? '') }}">
                @error('options.'.$label.'.option_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Opsi (opsional, maks 2MB)</label>
                <input type="file" name="options[{{ $label }}][image_path]"
                    class="form-control @error('options.'.$label.'.image_path') is-invalid @enderror" accept="image/*">
                @error('options.'.$label.'.image_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($option && $option->image_path)
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$option->image_path) }}" alt="Gambar opsi {{ $label }}"
                            class="img-thumbnail" style="max-height:120px;">
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" name="options[{{ $label }}][remove_image]" value="1"
                                id="removeOptionImage-{{ $label }}">
                            <label class="form-check-label" for="removeOptionImage-{{ $label }}">Hapus gambar saat ini</label>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mb-0">
                <label class="form-label">Skor (0–5) <span class="text-danger">*</span></label>
                <input type="number" name="options[{{ $label }}][score]" min="0" max="5"
                    class="form-control @error('options.'.$label.'.score') is-invalid @enderror"
                    value="{{ old('options.'.$label.'.score', $option->score ?? 0) }}" required>
                @error('options.'.$label.'.score')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
@endforeach
