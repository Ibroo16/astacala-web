@extends('layouts.app')

@section('title', 'Beranda')
@section('body_class', 'page-home')

@section('content')
<section class="hero">
    <div class="container hero__inner">
        <div class="hero__text">
            <p class="eyebrow">Boardgame petualangan &middot; Astacala</p>
            <h1>Jejak di <span>Atas Langit</span></h1>
            <p class="lead">
                Pimpin regumu mendaki dari kaki gunung menuju puncak. Pilih karakter,
                kumpulkan item, lewati tempat-tempat berbahaya, dan selesaikan tantangan
                kartu aksi sebelum stamina habis.
            </p>
            <div class="hero__actions">
                <a href="{{ route('cards.index') }}" class="btn btn--gold btn--lg">Lihat Galeri Kartu</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn--ghost btn--lg">Daftar Gratis</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn--ghost btn--lg">Ke Dashboard</a>
                @endguest
            </div>
        </div>
        <div class="hero__board">
            <img src="{{ asset('images/board.jpg') }}" alt="Papan permainan Jejak di Atas Langit">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section__title">Enam Jenis Kartu</h2>
        <div class="types">
            <a class="type-box type-box--character" href="{{ route('cards.index', ['type' => 'character']) }}">
                <h3>Character</h3>
                <p>Pemandu regu dengan kemampuan khusus, seperti navigasi jalur curam atau membaca badai.</p>
            </a>
            <a class="type-box type-box--item" href="{{ route('cards.index', ['type' => 'item']) }}">
                <h3>Item</h3>
                <p>Perlengkapan pendakian: tali karmantel, sepatu gunung, peta &amp; kompas, logistik.</p>
            </a>
            <a class="type-box type-box--place" href="{{ route('cards.index', ['type' => 'place']) }}">
                <h3>Place</h3>
                <p>Lokasi di papan: kemah, pos pendakian, jembatan jurang, sampai air terjun.</p>
            </a>
            <a class="type-box type-box--action" href="{{ route('cards.index', ['type' => 'action']) }}">
                <h3>Action</h3>
                <p>Tantangan fisik nyata: push up, tahan nafas, jalan jongkok. Bayar dengan stamina.</p>
            </a>
            <a class="type-box type-box--special" href="{{ route('cards.index', ['type' => 'special']) }}">
                <h3>Special</h3>
                <p>Kejutan di jalur: maju 3 langkah, lompat ke pos berikutnya, berbagi kartu, atau justru mundur.</p>
            </a>
            <a class="type-box type-box--clue" href="{{ route('cards.index', ['type' => 'clue']) }}">
                <h3>Story / Clue</h3>
                <p>Potongan misteri pendaki yang hilang. Kumpulkan ketiganya untuk membuka True / Good Ending.</p>
            </a>
        </div>
    </div>
</section>

@if ($featured->isNotEmpty())
<section class="section">
    <div class="container">
        <h2 class="section__title">Sekilas Kartu</h2>
        <div class="card-grid">
            @foreach ($featured as $card)
                @include('cards._tile', ['card' => $card])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
