<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-base" content="{{ url('/api') }}">
    @auth
        @if (session('api_token'))
            {{-- token REST API untuk halaman panel (dipakai public/js/panel.js) --}}
            <meta name="api-token" content="{{ session('api_token') }}">
        @endif
    @endauth
    <title>@yield('title', 'Beranda') · Jejak di Atas Langit</title>
    @php
        $metaTitle = trim($__env->yieldContent('title', 'Beranda')) . ' · Jejak di Atas Langit';
        $metaDesc = trim($__env->yieldContent('description')) ?: 'Boardgame AR petualangan pendakian untuk Astacala. Daki gunung bersama regumu, selesaikan misi di setiap Pos, dan ungkap misteri pendaki yang hilang.';
        $metaImage = asset('images/og-image.jpg');
    @endphp
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="theme-color" content="#2b1a0e">
    {{-- ikon tab browser & layar utama HP --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    {{-- pratinjau saat link dibagikan (WhatsApp, Instagram, Facebook, X, LINE, Telegram) --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Jejak di Atas Langit">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Logo Jejak di Atas Langit dan papan permainannya">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}?v={{ filemtime(public_path('css/animations.css')) }}">
    <script src="{{ asset('js/animations.js') }}?v={{ filemtime(public_path('js/animations.js')) }}" defer></script>
    <script src="{{ asset('js/palette.js') }}?v={{ filemtime(public_path('js/palette.js')) }}" defer></script>
</head>
<body class="@yield('body_class')">
@include('partials.loader')

<header class="topbar">
    <div class="container topbar__inner">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo-jejak.png') }}" alt="Jejak di Atas Langit">
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Buka menu">
        <label for="nav-toggle" class="nav-burger"><span></span><span></span><span></span></label>

        <button type="button" class="cmdk-trigger" data-cmdk-open aria-label="Cari (Ctrl+K)">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <span class="cmdk-trigger__label">Cari…</span><kbd data-cmdk-key>Ctrl K</kbd>
        </button>

        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('cards.index') }}" class="{{ request()->routeIs('cards.index', 'cards.show') ? 'active' : '' }}">Galeri Kartu</a>
            <a href="{{ route('map') }}" class="{{ request()->routeIs('map') ? 'active' : '' }}">Peta</a>
            <a href="{{ route('guide') }}" class="{{ request()->routeIs('guide') ? 'active' : '' }}">Cara Bermain</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
            @auth
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard', 'panel.*', 'profile') ? 'active' : '' }}">{{ auth()->user()->is_admin ? 'Panel Admin' : 'Dashboard' }}</a>
                <span class="nav__user" title="{{ auth()->user()->email }}">{{ auth()->user()->name }}
                    <small class="role-chip {{ auth()->user()->is_admin ? 'role-chip--admin' : '' }}">{{ auth()->user()->role_label }}</small></span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="btn btn--red btn--sm">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn--gold btn--sm">Daftar</a>
            @endauth
        </nav>
    </div>
</header>

<main class="main">
    <div class="container">
        @if (session('success'))
            <div class="alert alert--success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert--error">{{ session('error') }}</div>
        @endif
    </div>

    @yield('content')
</main>

<footer class="footer">
    <div class="container footer__inner">
        <div class="footer__logos">
            <img src="{{ asset('images/logo-astacala.png') }}" alt="Astacala">
            <img src="{{ asset('images/logo-tim.png') }}" alt="Tim 6CM 48-02" class="round">
        </div>
        <p>Boardgame <strong>Jejak di Atas Langit</strong> &middot; dibuat untuk Astacala &middot; Tim 6CM 48-02
            &middot; <a href="{{ route('api.docs') }}" class="footer__link">Dokumentasi API</a></p>
    </div>
</footer>

@include('partials.palette-data')
@stack('scripts')
</body>
</html>
