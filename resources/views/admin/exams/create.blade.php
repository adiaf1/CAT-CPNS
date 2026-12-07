@extends('layouts.app')

@section('title', 'Tambah Paket Ujian')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Paket Ujian /</span> Tambah</h4>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.exams.store') }}">
                @csrf
                @include('admin.exams._form', [
                    'categories' => $categories,
                    'existingCompositions' => $existingCompositions,
                    'exam' => null,
                ])

                <button type="submit" class="btn btn-primary">Simpan Paket Ujian</button>
                <a href="{{ route('admin.exams.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
