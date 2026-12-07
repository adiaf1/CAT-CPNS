@extends('layouts.app')

@section('title', 'Tambah Soal')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Bank Soal /</span> Tambah Soal</h4>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.questions.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.questions._form', [
                    'categories' => $categories,
                    'optionLabels' => $optionLabels,
                    'question' => null,
                ])

                <button type="submit" class="btn btn-primary">Simpan Soal</button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
