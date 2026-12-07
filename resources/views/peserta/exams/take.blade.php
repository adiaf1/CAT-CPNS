@extends('layouts.exam')

@section('title', 'Mengerjakan Soal')

@section('exam-title', $exam->title)

@push('styles')
<style>
    /* Opsi jawaban: kartu terpisah + spacing, ikuti warna Sneat theme */
    .answer-option {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        cursor: pointer;
        background-color: transparent;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }

    .answer-option:hover {
        border-color: var(--bs-primary) !important;
    }

    .answer-option .answer-option-input {
        float: none;
        margin-left: 0;
        margin-top: 0.35rem;
        margin-right: 0;
        flex-shrink: 0;
        width: 1.2rem;
        height: 1.2rem;
    }

    .answer-option .answer-option-content {
        min-width: 0; /* supaya teks panjang/gambar tidak menumpuk keluar kartu */
        overflow-wrap: anywhere;
    }

    .answer-option .answer-option-letter {
        display: inline-block;
        min-width: 1.5rem;
        flex-shrink: 0;
        font-weight: 700;
    }

    .answer-option .answer-option-text {
        display: block;
    }

    .answer-option .answer-option-image img {
        max-width: 100%;
        max-height: 220px;
        height: auto;
    }

    /* Pilihan yang dipilih */
    .answer-option:has(.answer-option-input:checked) {
        border-color: var(--bs-primary) !important;
        box-shadow: 0 0 0 0.15rem color-mix(in sRGB, var(--bs-primary) 25%, transparent);
        background-color: color-mix(in sRGB, var(--bs-primary) 8%, transparent);
    }
</style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ $exam->title }}</h4>
            <p class="text-muted mb-0">
                Durasi {{ $exam->duration_minutes }} menit
                @if ($exam->description)
                    &middot; {{ $exam->description }}
                @endif
            </p>
        </div>
        <span class="badge bg-label-primary">
            <span id="answered-count">{{ $answeredCount }}</span> / {{ $totalQuestions }} dikerjakan
        </span>
    </div>

    @if ($totalQuestions === 0)
        <div class="alert alert-warning" role="alert">
            Belum ada soal untuk paket ujian ini.
        </div>
    @else
        {{-- Navigasi soal per halaman + status sudah/belum dikerjakan --}}
        <div class="card mb-4">
            <div class="card-body py-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <span class="fw-medium">Navigasi Soal</span>
                    <span class="small text-muted">
                        <span class="badge bg-success me-1">&nbsp;</span>Sudah dikerjakan
                        <span class="badge bg-danger me-1 ms-2">&nbsp;</span>Belum dikerjakan
                        <span class="badge bg-primary me-1 ms-2">&nbsp;</span>Sedang dibuka
                    </span>
                </div>
                <div class="d-flex flex-wrap gap-2" id="question-nav">
                    @for ($i = 1; $i <= $totalQuestions; $i++)
                        @php($navQuestion = $questions->get($i - 1))
                        @php($answered = $answeredQuestionIds->contains((int) $navQuestion->id))
                        @php($isCurrent = $i === $questionNumber)
                        @php($buttonClass = $isCurrent ? 'btn-primary' : ($answered ? 'btn-success' : 'btn-danger'))
                        @php($answeredLabel = $answered ? 'Sudah dikerjakan' : 'Belum dikerjakan')
                        <a
                            href="{{ route('peserta.exams.question', ['exam' => $exam, 'question' => $i]) }}"
                            class="js-question-nav btn btn-sm {{ $buttonClass }} {{ $isCurrent ? 'current-question active border-2' : '' }}"
                            data-question-id="{{ $navQuestion->id }}"
                            data-order="{{ $i }}"
                            data-answered="{{ $answered ? '1' : '0' }}"
                            data-current="{{ $isCurrent ? '1' : '0' }}"
                            title="{{ $answeredLabel }}{{ $isCurrent ? ' - Sedang dibuka' : '' }}"
                            aria-current="{{ $isCurrent ? 'page' : 'false' }}">
                            {{ $i }}
                            <span class="visually-hidden answered-text">{{ $answeredLabel }}</span>
                            @if ($isCurrent)
                                <span class="visually-hidden">Sedang dibuka</span>
                            @endif
                        </a>
                    @endfor
                </div>
            </div>
        </div>

        {{-- Prev / Next di atas soal + di bawah navigasi soal --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <a
                href="{{ route('peserta.exams.question', ['exam' => $exam, 'question' => max(1, $questionNumber - 1)]) }}"
                class="js-page-nav btn btn-outline-primary {{ $questionNumber <= 1 ? 'disabled' : '' }}"
                @if ($questionNumber <= 1) aria-disabled="true" @endif>
                &larr; Sebelumnya
            </a>
            <span class="text-muted">Halaman {{ $questionNumber }} dari {{ $totalQuestions }}</span>
            <a
                href="{{ route('peserta.exams.question', ['exam' => $exam, 'question' => min($totalQuestions, $questionNumber + 1)]) }}"
                class="js-page-nav btn btn-outline-primary {{ $questionNumber >= $totalQuestions ? 'disabled' : '' }}"
                @if ($questionNumber >= $totalQuestions) aria-disabled="true" @endif>
                Berikutnya &rarr;
            </a>
        </div>

        {{-- Satu soal per halaman --}}
        <div class="card mb-4" id="soal-{{ $questionNumber }}">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-label-primary">Soal {{ $questionNumber }} dari {{ $totalQuestions }}</span>
                    @if ($currentQuestion->category)
                        <span class="badge bg-label-secondary">{{ $currentQuestion->category->code }}</span>
                    @endif
                </div>

                <div class="mb-3">
                    <p class="fw-medium mb-0" style="white-space: pre-line;">{{ $currentQuestion->question_text }}</p>
                </div>

                @if ($currentQuestion->image_path)
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$currentQuestion->image_path) }}"
                            alt="Gambar soal {{ $questionNumber }}" class="img-fluid rounded border">
                    </div>
                @endif

                {{-- 5 opsi jawaban A-E - tampilan kartu terpisah, tidak menumpuk --}}
                @foreach ($currentQuestion->options->sortBy('option_label')->values() as $option)
                    @php($optionInputId = 'q'.$currentQuestion->id.'-'.$option->option_label)
                    <label class="answer-option p-3 border rounded w-100 d-flex align-items-start gap-3 mb-3"
                        for="{{ $optionInputId }}">
                        <input
                            class="form-check-input answer-option-input flex-shrink-0 mt-1 js-answer"
                            type="radio"
                            name="answers[{{ $currentQuestion->id }}]"
                            id="{{ $optionInputId }}"
                            value="{{ $option->id }}"
                            data-question-id="{{ $currentQuestion->id }}"
                            @checked($currentAnswer?->option_id == $option->id)>
                        <span class="flex-grow-1 answer-option-content">
                            <span class="d-flex align-items-start gap-2 mb-1">
                                <strong class="answer-option-letter">{{ $option->option_label }}.</strong>
                                @if ($option->option_text)
                                    <span class="answer-option-text" style="white-space: pre-line;">{{ $option->option_text }}</span>
                                @endif
                            </span>
                            @if ($option->image_path)
                                <span class="answer-option-image d-block mt-2">
                                    <img src="{{ asset('storage/'.$option->image_path) }}"
                                        alt="Gambar opsi {{ $option->option_label }}" class="img-fluid rounded border">
                                </span>
                            @endif
                        </span>
                    </label>
                @endforeach

                <div class="form-check form-switch mt-3">
                    <input
                        class="form-check-input js-doubtful"
                        type="checkbox"
                        name="doubtful[{{ $currentQuestion->id }}]"
                        value="1"
                        id="doubtful"
                        data-question-id="{{ $currentQuestion->id }}"
                        @checked($currentAnswer?->is_doubtful)>
                    <label class="form-check-label" for="doubtful">Ragu-ragu</label>
                </div>

                {{-- Status simpan otomatis --}}
                <div class="mt-3 small text-muted" id="save-status" role="status" aria-live="polite">Jawaban tersimpan otomatis saat dipilih.</div>
            </div>
        </div>

        <form id="finish-form" method="POST" action="{{ route('peserta.exams.submit', $exam) }}">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('peserta.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Selesai &amp; Kirim Jawaban</button>
            </div>
        </form>
    @endif
@endsection

@push('scripts')
@if ($totalQuestions > 0)
<script>
    (function () {
        var answerUrl = @json(route('peserta.exams.answer', $exam));
        var csrf = @json(csrf_token());
        var questionId = @json($currentQuestion->id);
        var pendingSave = Promise.resolve();
        var saveStatus = document.getElementById('save-status');

        function setStatus(message, type) {
            if (!saveStatus) { return; }
            saveStatus.textContent = message;
            saveStatus.classList.remove('text-muted', 'text-success', 'text-danger');
            saveStatus.classList.add(type || 'text-muted');
        }

        function currentlySelectedOption() {
            var checked = document.querySelector('.js-answer:checked');
            return checked ? checked.value : null;
        }

        function updateNav(answeredIds) {
            var ids = (answeredIds || []).map(function (id) { return parseInt(id, 10); });
            document.querySelectorAll('.js-question-nav').forEach(function (btn) {
                var id = parseInt(btn.getAttribute('data-question-id'), 10);
                var answered = ids.indexOf(id) !== -1;
                var answeredLabel = answered ? 'Sudah dikerjakan' : 'Belum dikerjakan';
                var isCurrent = btn.getAttribute('aria-current') === 'page' || btn.classList.contains('current-question');
                btn.classList.remove('btn-success', 'btn-danger', 'btn-primary');
                if (isCurrent) {
                    btn.classList.add('btn-primary'); // warna khusus: halaman soal sedang dibuka
                } else {
                    btn.classList.add(answered ? 'btn-success' : 'btn-danger');
                }
                btn.setAttribute('data-answered', answered ? '1' : '0');
                btn.title = answeredLabel + (isCurrent ? ' - Sedang dibuka' : '');
                var hidden = btn.querySelector('.answered-text');
                if (hidden) { hidden.textContent = answeredLabel; }
            });
            var countEl = document.getElementById('answered-count');
            if (countEl) { countEl.textContent = ids.length; }
        }

        function send(payload) {
            setStatus('Menyimpan...', 'text-muted');
            pendingSave = fetch(answerUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(function (response) {
                if (!response.ok) { throw new Error('Gagal menyimpan'); }
                return response.json();
            })
            .then(function (data) {
                updateNav(data.answered_question_ids || []);
                setStatus('Tersimpan', 'text-success');
                return data;
            })
            .catch(function () {
                setStatus('Gagal menyimpan', 'text-danger');
            });
            return pendingSave;
        }

        // Proses simpan ketika memilih salah satu jawaban
        document.querySelectorAll('.js-answer').forEach(function (input) {
            input.addEventListener('change', function () {
                send({
                    question_id: questionId,
                    option_id: input.value,
                    is_doubtful: document.getElementById('doubtful') ? document.getElementById('doubtful').checked : false
                });
            });
        });

        // Simpan status ragu-ragu
        var doubtful = document.getElementById('doubtful');
        if (doubtful) {
            doubtful.addEventListener('change', function () {
                send({
                    question_id: questionId,
                    option_id: currentlySelectedOption(),
                    is_doubtful: doubtful.checked
                });
            });
        }

        // Pastikan pendingSave selesai sebelum pindah halaman
        document.querySelectorAll('.js-question-nav, .js-page-nav').forEach(function (link) {
            link.addEventListener('click', async function (event) {
                if (link.classList.contains('disabled')) { event.preventDefault(); return; }
                event.preventDefault();
                var href = link.href;
                await pendingSave;
                window.location.href = href;
            });
        });

        // Pastikan pendingSave selesai sebelum submit
        var finishForm = document.getElementById('finish-form');
        if (finishForm) {
            finishForm.addEventListener('submit', async function (event) {
                event.preventDefault();
                await pendingSave;
                finishForm.submit();
            });
        }
    })();
</script>
@endif
@endpush
