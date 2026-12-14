@extends('layouts.app')

@section('title', 'Tentang')

@php
    // Anggota tim — ubah di sini kalau ada perubahan
    $team = [
        ['name' => 'Fairuz Mohammad Yafi',    'nim' => '707082430002', 'role' => 'Desain Boardgame'],
        ['name' => 'Naufal Naqajiwa Mulian',  'nim' => '707082400038', 'role' => 'Desain Kartu'],
        ['name' => 'Andika Setia Pambudi',    'nim' => '707082400081', 'role' => 'Desain Kartu'],
        ['name' => 'Malik Ibrahim',           'nim' => '707082400100', 'role' => 'Pemrograman Web'],
        ['name' => 'Muhamad Nuriza Ali',      'nim' => '707082400045', 'role' => 'Pemrograman Web'],
        ['name' => 'Benediktus Evan Saputra', 'nim' => '707082400015', 'role' => 'Aplikasi Mobile'],
    ];
@endphp

@section('content')
<div class="container">

    {{-- Pembuka --}}
    <section class="about-hero panel">
        <div class="about-hero__text">
            <p class="eyebrow">Tentang Proyek</p>
            <h1>Jejak di Atas Langit</h1>
            <p class="lead">
                Boardgame petualangan pendakian gunung yang dibuat untuk <strong>Astacala</strong>.
                Pemain memimpin regu pendaki dari kaki gunung menuju puncak, sambil mengatur
                stamina, memakai perlengkapan, dan menghadapi medan serta cuaca yang berubah.
            </p>
            <p>
                Selain boardgame fisik, proyek ini juga punya versi digital, aplikasi mobile,
                dan web ini sebagai pusat data kartu. Semua kartu di web ini bisa diakses lewat
                REST API untuk aplikasi mobile.
            </p>
        </div>
        <div class="about-hero__img">
            <img src="{{ asset('images/menu.jpg') }}" alt="Menu utama Jejak di Atas Langit">
        </div>
    </section>

    {{-- Cara bermain --}}
    <section class="section">
        <h2 class="section__title">Cara Bermain</h2>
        <ol class="steps">
            <li>
                <span class="steps__num">1</span>
                <h3>Pilih Karakter</h3>
                <p>Setiap pemain memilih pemandu (Character Card) dengan special ability masing-masing.</p>
            </li>
            <li>
                <span class="steps__num">2</span>
                <h3>Lempar Dadu &amp; Melangkah</h3>
                <p>Bergerak di jalur papan dari perkemahan di kaki gunung menuju kawah di puncak.</p>
            </li>
            <li>
                <span class="steps__num">3</span>
                <h3>Hadapi Tempat</h3>
                <p>Petak tertentu membuka Place Card: ada yang memulihkan stamina, ada yang membuat mundur.</p>
            </li>
            <li>
                <span class="steps__num">4</span>
                <h3>Pakai Item &amp; Aksi</h3>
                <p>Gunakan Item Card, atau selesaikan tantangan fisik Action Card dengan membayar stamina.</p>
            </li>
        </ol>
    </section>

    {{-- Tim --}}
    <section class="section">
        <h2 class="section__title">Tim 6CM &middot; 48-02</h2>
        <div class="team-wrap">
            <img src="{{ asset('images/logo-tim.png') }}" alt="Logo Tim 6CM 48-02" class="team-logo">
            <div class="team">
                @foreach ($team as $m)
                    <div class="member">
                        <div class="member__avatar">{{ collect(explode(' ', $m['name']))->take(2)->map(fn ($w) => $w[0])->implode('') }}</div>
                        <div>
                            <h3>{{ $m['name'] }}</h3>
                            <p class="muted small">{{ $m['nim'] }}</p>
                            <span class="role">{{ $m['role'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Info proyek --}}
    <section class="section">
        <div class="info-grid">
            <div class="panel info">
                <img src="{{ asset('images/logo-astacala.png') }}" alt="Astacala" class="info__logo">
                <h3>Klien</h3>
                <p><strong>Astacala</strong><br>
                   <span class="muted small">Perhimpunan Mahasiswa Pecinta Alam Telkom University</span></p>
                <p class="small">Boardgame ini dirancang untuk mengenalkan dunia pendakian dan keselamatan di alam bebas dengan cara yang seru.</p>
            </div>
            <div class="panel info">
                <h3>Mata Kuliah</h3>
                <p>Pemrograman Web Interaktif 2<br>
                   <span class="muted small">S1 Terapan Teknologi Rekayasa Multimedia &middot; Telkom University</span></p>
                <h3>Dosen Pengampu</h3>
                <p>Rizky Kharisma, S.Tr.Kom., M.T.</p>
                <p>Dr. Toufan Diansyah Tambunan, S.T., M.T.</p>
            </div>
            <div class="panel info">
                <h3>Teknologi Web</h3>
                <ul class="tech">
                    <li>Laravel 12 (PHP 8.2+)</li>
                    <li>MySQL</li>
                    <li>Blade + CSS</li>
                    <li>REST API + Laravel Sanctum</li>
                </ul>
                <a href="{{ url('/api/cards') }}" class="small">Lihat contoh API &rarr;</a>
            </div>
        </div>
    </section>

    <div class="center">
        <a href="{{ route('cards.index') }}" class="btn btn--gold btn--lg">Jelajahi Galeri Kartu</a>
    </div>
</div>
@endsection
