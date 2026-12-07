<!doctype html>
<html lang="id" class="layout-wide customizer-hide" dir="ltr" data-skin="default"
    data-assets-path="{{ asset('sneat2/assets') }}/" data-template="horizontal-menu-template" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'Login') - CAT CPNS</title>
    <meta name="description" content="CAT CPNS - Computer Assisted Test">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat2/assets/img/favicon/favicon.ico') }}">

    {{-- Sneat (Bootstrap 5) PRO - aset lokal public/sneat2, template horizontal-menu-template, TANPA CDN --}}
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/libs/@form-validation/form-validation.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/css/pages/page-auth.css') }}">

    {{-- Helpers + template customizer + config - aset lokal --}}
    <script src="{{ asset('sneat2/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('sneat2/assets/js/config.js') }}"></script>

    @stack('styles')
</head>
<body>
    @yield('content')

    {{-- Core JS Sneat - aset lokal, tanpa CDN --}}
    <script src="{{ asset('sneat2/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/@algolia/autocomplete-js.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/i18n/i18n.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/@form-validation/popular.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>
    <script src="{{ asset('sneat2/assets/js/main.js') }}"></script>
    <script src="{{ asset('sneat2/assets/js/pages-auth.js') }}"></script>

    @stack('scripts')
</body>
</html>
