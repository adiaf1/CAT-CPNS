@php
    $exam = $exam ?? null;
    $existingCompositions = $existingCompositions ?? [];
@endphp

<div class="mb-3">
    <label class="form-label">Judul <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $exam->title ?? '') }}" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $exam->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Durasi (menit) <span class="text-danger">*</span></label>
        <input type="number" name="duration_minutes" min="1"
            class="form-control @error('duration_minutes') is-invalid @enderror"
            value="{{ old('duration_minutes', $exam->duration_minutes ?? 100) }}" required>
        @error('duration_minutes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Session PIN (maks 10)</label>
        <div class="input-group">
            <input type="text" name="session_pin" id="session_pin" maxlength="10"
                class="form-control @error('session_pin') is-invalid @enderror"
                value="{{ old('session_pin', $exam->session_pin ?? '') }}">
            <button type="button" class="btn btn-outline-primary" id="generate-pin">Generate PIN</button>
        </div>
        @error('session_pin')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        <div class="form-text">Acak 6 karakter huruf kapital &amp; angka.</div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="form-check form-switch mt-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="examIsActive"
                @checked(old('is_active', $exam->is_active ?? true))>
            <label class="form-check-label" for="examIsActive">Aktif</label>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Mulai</label>
        <input type="datetime-local" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
            value="{{ old('start_time', $exam?->start_time?->format('Y-m-d\TH:i')) }}">
        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Selesai</label>
        <input type="datetime-local" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
            value="{{ old('end_time', $exam?->end_time?->format('Y-m-d\TH:i')) }}">
        @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<hr>

<h5 class="mb-3">Komposisi Ujian</h5>
<p class="text-muted">Isi <code>question_count</code> per kategori. Tidak boleh melebihi jumlah soal aktif di bank soal.</p>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Soal Aktif Tersedia</th>
                <th style="max-width:160px;">Jumlah Soal (question_count)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                @php($current = old('compositions.'.$category->id.'.question_count', $existingCompositions[$category->id] ?? 0))
                <tr>
                    <td>
                        <span class="badge bg-label-primary">{{ $category->code }}</span>
                        {{ $category->name }}
                    </td>
                    <td>
                        <span class="badge bg-label-secondary">{{ $category->active_questions_count }} soal aktif</span>
                    </td>
                    <td>
                        <input type="number" name="compositions[{{ $category->id }}][question_count]"
                            class="form-control @error('compositions.'.$category->id.'.question_count') is-invalid @enderror"
                            min="0" max="{{ $category->active_questions_count }}" value="{{ $current }}">
                        @error('compositions.'.$category->id.'.question_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@push('scripts')
<script>
    (function () {
        var btn = document.getElementById('generate-pin');
        if (!btn) { return; }
        btn.addEventListener('click', function () {
            fetch(@json(route('admin.exams.generate-pin')), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data && data.session_pin) {
                    document.getElementById('session_pin').value = data.session_pin;
                }
            })
            .catch(function () {});
        });
    })();
</script>
@endpush
