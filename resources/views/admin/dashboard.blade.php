@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin /</span> Dashboard</h4>

    <div class="row g-4">
        {{-- Card Sneat: jumlah kategori --}}
        <div class="col-lg-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold">Jumlah Kategori</span>
                    </div>
                    <h2 class="mb-0">{{ $categoryCount }}</h2>
                    <small class="text-muted">Kategori soal</small>
                </div>
            </div>
        </div>

        {{-- Card Sneat: jumlah soal --}}
        <div class="col-lg-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold">Jumlah Soal</span>
                    </div>
                    <h2 class="mb-0">{{ $questionCount }}</h2>
                    <small class="text-muted">Total pertanyaan</small>
                </div>
            </div>
        </div>

        {{-- Card Sneat: jumlah paket ujian --}}
        <div class="col-lg-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold">Jumlah Paket Ujian</span>
                    </div>
                    <h2 class="mb-0">{{ $examCount }}</h2>
                    <small class="text-muted">Total paket ujian</small>
                </div>
            </div>
        </div>
    </div>
@endsection
