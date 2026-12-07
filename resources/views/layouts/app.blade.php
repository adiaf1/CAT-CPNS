<!doctype html>
<html lang="id" class="layout-navbar-fixed layout-menu-fixed layout-compact customizer-hide" dir="ltr"
    data-skin="default" data-assets-path="{{ asset('sneat2/assets') }}/" data-template="horizontal-menu-template"
    data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'Dashboard') - CAT CPNS</title>
    <meta name="description" content="CAT CPNS - Computer Assisted Test">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat2/assets/img/favicon/favicon.ico') }}">

    {{-- Sneat (Bootstrap 5) PRO - aset lokal public/sneat2, template horizontal-menu-template, TANPA CDN --}}
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat2/assets/vendor/fonts/flag-icons.css') }}">

    {{-- Helpers + template customizer + config - aset lokal --}}
    <script src="{{ asset('sneat2/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat2/assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('sneat2/assets/js/config.js') }}"></script>

    @stack('styles')
</head>
<body>
    @php($user = auth()->user())
    @php($isAdmin = $user && $user->role === 'admin')
    @php($homeRoute = $isAdmin ? route('admin.dashboard') : route('peserta.dashboard'))

    {{-- Layout wrapper horizontal Sneat --}}
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">
            {{-- Navbar --}}
            <nav class="layout-navbar navbar navbar-expand-xl align-items-center" id="layout-navbar">
                <div class="container-xxl">
                    {{-- Brand --}}
                    <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
                        <a href="{{ $homeRoute }}" class="app-brand-link gap-2">
                            @include('partials.sneat-logo')
                            <span class="app-brand-text demo menu-text fw-bold text-heading">CAT CPNS</span>
                        </a>
                        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none" aria-label="Tutup menu">
                            <i class="icon-base bx bx-chevron-left d-flex align-items-center justify-content-center"></i>
                        </a>
                    </div>
                    {{-- /Brand --}}

                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)" aria-label="Buka menu">
                            <i class="icon-base bx bx-menu icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
                        <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                            {{-- Style Switcher: Light / Dark / System --}}
                            <li class="nav-item dropdown me-2 me-xl-0">
                                <a
                                    class="nav-link dropdown-toggle hide-arrow"
                                    id="nav-theme"
                                    href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <i class="icon-base bx bx-sun icon-md theme-icon-active"></i>
                                    <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
                                    <li>
                                        <button
                                            type="button"
                                            class="dropdown-item align-items-center active"
                                            data-bs-theme-value="light"
                                            aria-pressed="false">
                                            <span><i class="icon-base bx bx-sun icon-md me-3" data-icon="sun"></i>Light</span>
                                        </button>
                                    </li>
                                    <li>
                                        <button
                                            type="button"
                                            class="dropdown-item align-items-center"
                                            data-bs-theme-value="dark"
                                            aria-pressed="true">
                                            <span><i class="icon-base bx bx-moon icon-md me-3" data-icon="moon"></i>Dark</span>
                                        </button>
                                    </li>
                                    <li>
                                        <button
                                            type="button"
                                            class="dropdown-item align-items-center"
                                            data-bs-theme-value="system"
                                            aria-pressed="false">
                                            <span><i class="icon-base bx bx-desktop icon-md me-3" data-icon="desktop"></i>System</span>
                                        </button>
                                    </li>
                                </ul>
                            </li>
                            {{-- / Style Switcher --}}

                            {{-- User + Logout --}}
                            <li class="nav-item d-flex align-items-center me-3 d-none d-sm-flex">
                                <span class="fw-medium me-2">{{ $user->name ?? 'Pengguna' }}</span>
                                <span class="badge bg-label-primary">{{ $user->role ?? '' }}</span>
                            </li>
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('sneat2/assets/img/avatars/1.png') }}" alt class="rounded-circle">
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item disabled" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ asset('sneat2/assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">{{ $user->name ?? 'Pengguna' }}</h6>
                                                    <small class="text-body-secondary">{{ $user->email ?? '' }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" id="logout-form" class="px-3 py-1">
                                            @csrf
                                            <button type="submit" class="dropdown-item px-2 py-1" onclick="return confirm('Yakin ingin keluar?');">
                                                <i class="icon-base bx bx-power-off icon-md me-3"></i><span>Logout</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            {{-- /Navbar --}}

            <div class="layout-page">
                {{-- Content wrapper + menu horizontal --}}
                <div class="content-wrapper">
                    {{-- Menu horizontal Sneat dinamis sesuai role --}}
                    <aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu flex-grow-0">
                        <div class="container-xxl d-flex h-100">
                            <ul class="menu-inner">
                                @if ($isAdmin)
                                    <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                        <a href="{{ route('admin.dashboard') }}" class="menu-link">
                                            <i class="menu-icon icon-base bx bx-home-smile"></i>
                                            <div>Dashboard</div>
                                        </a>
                                    </li>
                                    <li class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                        <a href="{{ route('admin.categories.index') }}" class="menu-link">
                                            <i class="menu-icon icon-base bx bx-category"></i>
                                            <div>Kategori</div>
                                        </a>
                                    </li>
                                    <li class="menu-item {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">
                                        <a href="{{ route('admin.questions.index') }}" class="menu-link">
                                            <i class="menu-icon icon-base bx bx-help-circle"></i>
                                            <div>Bank Soal</div>
                                        </a>
                                    </li>
                                    <li class="menu-item {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}">
                                        <a href="{{ route('admin.exams.index') }}" class="menu-link">
                                            <i class="menu-icon icon-base bx bx-detail"></i>
                                            <div>Paket Ujian</div>
                                        </a>
                                    </li>
                                @else
                                    <li class="menu-item {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                                        <a href="{{ route('peserta.dashboard') }}" class="menu-link">
                                            <i class="menu-icon icon-base bx bx-home-smile"></i>
                                            <div>Dashboard</div>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </aside>
                    {{-- /Menu --}}

                    {{-- Content --}}
                    <div class="container-xxl flex-grow-1 container-p-y">
                        {{-- Alert flash message --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                {{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                    {{-- /Content --}}

                    {{-- Footer --}}
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl">
                            <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                                <div class="mb-2 mb-md-0">&copy; {{ date('Y') }} CAT CPNS</div>
                            </div>
                        </div>
                    </footer>
                    {{-- /Footer --}}

                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
        <div class="drag-target"></div>
    </div>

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
    <script src="{{ asset('sneat2/assets/js/main.js') }}"></script>

    @stack('scripts')
</body>
</html>
