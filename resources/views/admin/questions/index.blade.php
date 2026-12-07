@extends('layouts.app')

@section('title', 'Bank Soal')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Admin /</span> Bank Soal</h4>
        <a href="{{ route('admin.questions.create') }}" class="btn btn-primary">+ Tambah Soal</a>
    </div>

    {{-- Filter + pencarian --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.questions.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($selectedCategoryId == $category->id)>
                                {{ $category->code }} - {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Cari teks soal</label>
                    <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Kata kunci...">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kategori</th>
                            <th>Teks Soal</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($questions as $question)
                            <tr>
                                <td>{{ $questions->firstItem() + $loop->index }}</td>
                                <td><span class="badge bg-label-primary">{{ $question->category->code ?? '-' }}</span></td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit(strip_tags($question->question_text), 80) }}
                                    @if ($question->image_path)
                                        <span class="badge bg-label-secondary">gambar</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($question->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.questions.edit', $question) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.questions.destroy', $question) }}"
                                        class="d-inline" onsubmit="return confirm('Hapus soal ini beserta opsi & gambarnya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada soal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Bootstrap 5 / Sneat --}}
            <div class="mt-3">
                {{ $questions->links() }}
            </div>
        </div>
    </div>
@endsection
