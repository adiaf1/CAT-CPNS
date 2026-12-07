<!doctype html>
<html lang="id" class="layout-wide customizer-hide" dir="ltr" data-skin="default"
    data-assets-path="{{ asset('sneat2/assets') }}/" data-template="horizontal-menu-template" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'Ujian') - CAT CPNS</title>
    <meta name="description" content="CAT CPNS - Computer Assisted Test">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat2/assets/img/favicon/favicon.ico') }}">

    {{-- Sneat (Bootstrap 5) PRO - aset lokal public/sneat2, template horizontal-menu-template, TANPA CDN. Halaman ujian bersih tanpa sidebar. --}}
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">

    {{-- Helpers + template customizer + config - aset lokal (mengikuti theme config Sneat) --}}
    <script src="{{ asset('sneat2/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('sneat2/assets/js/config.js') }}"></script>

    @stack('styles')
</head>
<body>
    {{-- Layout horizontal bersih untuk ujian: tanpa sidebar/menu horizontal --}}
    <nav class="navbar navbar-expand-xl bg-navbar-theme border-bottom" id="layout-navbar">
        <div class="container-xxl d-flex align-items-center justify-content-between">
            <a href="#" class="app-brand d-flex align-items-center gap-2 text-decoration-none">
                @include('partials.sneat-logo')
                <span class="app-brand-text demo menu-text fw-bold text-heading mb-0 h1">@yield('exam-title', 'Ujian CAT CPNS')</span>
            </a>
            @hasSection('exam-status')
                <div class="d-flex align-items-center gap-3">
                    @yield('exam-status')
                </div>
            @endif
        </div>
    </nav>

    <main class="container-xxl py-4">
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    {{-- Sneat / Bootstrap 5 - aset lokal, tanpa CDN --}}
    <script src="{{ asset('sneat2/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/@algolia/autocomplete-js.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('sneat2/assets/js/main.js') }}"></script>

    @stack('scripts')
</body>
</html>
