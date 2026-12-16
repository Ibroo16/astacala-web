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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}?v={{ filemtime(public_path('css/animations.css')) }}">
    <script src="{{ asset('js/animations.js') }}?v={{ filemtime(public_path('js/animations.js')) }}" defer></script>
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

        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('cards.index') }}" class="{{ request()->routeIs('cards.index', 'cards.show') ? 'active' : '' }}">Galeri Kartu</a>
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
        <p>Boardgame <strong>Jejak di Atas Langit</strong> &middot; dibuat untuk Astacala &middot; Tim 6CM 48-02</p>
    </div>
</footer>

@stack('scripts')
</body>
</html>
