@extends('layouts.app')

@section('title', 'Paket Ujian')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Admin /</span> Paket Ujian</h4>
        <a href="{{ route('admin.exams.create') }}" class="btn btn-primary">+ Tambah Paket Ujian</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Durasi (menit)</th>
                            <th>PIN</th>
                            <th>Komposisi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($exams as $exam)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $exam->title }}</td>
                                <td>{{ $exam->duration_minutes }}</td>
                                <td><span class="badge bg-label-secondary">{{ $exam->session_pin ?? '-' }}</span></td>
                                <td><span class="badge bg-label-primary">{{ $exam->exam_compositions_count }}</span></td>
                                <td>
                                    @if ($exam->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.exams.destroy', $exam) }}"
                                        class="d-inline" onsubmit="return confirm('Hapus paket ujian ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Belum ada paket ujian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
