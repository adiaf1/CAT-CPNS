@extends('layouts.app')

@section('title', 'Dashboard Peserta')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Peserta /</span> Dashboard</h4>

    {{-- Card + Table Sneat: daftar paket ujian aktif --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Daftar Paket Ujian Aktif</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul Ujian</th>
                            <th>Deskripsi</th>
                            <th>Durasi (menit)</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($exams as $exam)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $exam->title }}</td>
                                <td>{{ $exam->description ?? '-' }}</td>
                                <td>{{ $exam->duration_minutes }}</td>
                                <td>{{ optional($exam->start_time)->format('d M Y H:i') ?? '-' }}</td>
                                <td>{{ optional($exam->end_time)->format('d M Y H:i') ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('peserta.exams.show', $exam) }}" class="btn btn-sm btn-primary">
                                        Mengerjakan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada paket ujian aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
