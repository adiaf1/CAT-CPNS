@extends('layouts.auth')

@section('title', 'CAT CPNS')

@section('content')
    <div class="card">
        <div class="card-body text-center">
            <h4 class="mb-2">CAT CPNS</h4>
            <p class="text-muted">Computer Assisted Test CPNS.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        </div>
    </div>
@endsection
