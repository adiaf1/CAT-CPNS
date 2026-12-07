@extends('layouts.app')

@section('title', 'Edit Soal')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Bank Soal /</span> Edit Soal</h4>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.questions.update', $question) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.questions._form', [
                    'categories' => $categories,
                    'optionLabels' => $optionLabels,
                    'question' => $question,
                ])

                <button type="submit" class="btn btn-primary">Perbarui Soal</button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
