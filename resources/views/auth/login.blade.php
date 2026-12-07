@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    {{-- Sneat PRO horizontal-menu-template auth-login-cover --}}
    <div class="authentication-wrapper authentication-cover">
        {{-- Logo --}}
        <a href="{{ route('login') }}" class="app-brand auth-cover-brand gap-2">
            @include('partials.sneat-logo')
            <span class="app-brand-text demo text-heading fw-bold">CAT CPNS</span>
        </a>
        {{-- /Logo --}}

        <div class="authentication-inner row m-0">
            {{-- /Left Text --}}
            <div class="d-none d-lg-flex col-lg-7 col-xl-8 align-items-center p-5">
                <div class="w-100 d-flex justify-content-center">
                    <img
                        src="{{ asset('sneat2/assets/img/illustrations/boy-with-rocket-light.png') }}"
                        class="img-fluid"
                        alt="Login image"
                        width="700"
                        data-app-dark-img="illustrations/boy-with-rocket-dark.png"
                        data-app-light-img="illustrations/boy-with-rocket-light.png">
                </div>
            </div>
            {{-- /Left Text --}}

            {{-- Login --}}
            <div class="d-flex col-12 col-lg-5 col-xl-4 align-items-center authentication-bg p-sm-12 p-6">
                <div class="w-px-400 mx-auto mt-sm-12 mt-8">
                    <h4 class="mb-1">Selamat datang di CAT CPNS! 👋</h4>
                    <p class="mb-6">Silakan login ke akun Anda untuk memulai.</p>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="formAuthentication" class="mb-6" method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-6 form-control-validation">
                            <label for="email" class="form-label">Email</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                placeholder="Masukkan email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                autofocus
                                required>
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-password-toggle form-control-validation">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input
                                    type="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password"
                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                    aria-describedby="password"
                                    autocomplete="current-password"
                                    required>
                                <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="my-7">
                            <div class="d-flex justify-content-between">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember" value="1">
                                    <label class="form-check-label" for="remember-me">Ingat saya</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary d-grid w-100">Login</button>
                    </form>
                </div>
            </div>
            {{-- /Login --}}
        </div>
    </div>
@endsection
