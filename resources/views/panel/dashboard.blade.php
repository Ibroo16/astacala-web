@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container" data-page="dashboard" data-show-url="{{ url('/panel/sessions') }}" data-admin="{{ auth()->user()->is_admin ? 1 : 0 }}">
    @include('panel._nav')

    <div class="page-head">
        <div>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p class="muted">
                @if (auth()->user()->is_admin)
                    Ringkasan data game: misi, kartu, dan sesi permainan dari aplikasi mobile.
                @else
                    Akun pemain. Riwayat sesi permainanmu dari aplikasi mobile ada di bawah.
                @endif
            </p>
        </div>
        @if (auth()->user()->is_admin)
            <div class="actions actions--tight">
                <a href="{{ route('panel.missions.create') }}" class="btn btn--gold">+ Tambah Misi</a>
                <a href="{{ route('panel.cards.create') }}" class="btn btn--ghost">+ Tambah Kartu</a>
            </div>
        @endif
    </div>

    <div class="stats stats--4">
        <a href="{{ auth()->user()->is_admin ? route('panel.missions') : '#' }}" class="stat stat--place">
            <span class="stat__num" data-stat="missions"><span class="sk sk--num" aria-hidden="true"></span></span><span class="stat__label">Misi</span>
        </a>
        <a href="{{ auth()->user()->is_admin ? route('panel.cards') : route('cards.index') }}" class="stat stat--item">
            <span class="stat__num" data-stat="cards"><span class="sk sk--num" aria-hidden="true"></span></span><span class="stat__label">Kartu</span>
        </a>
        <a href="{{ route('panel.sessions') }}" class="stat stat--action">
            <span class="stat__num" data-stat="sessions"><span class="sk sk--num" aria-hidden="true"></span></span>
            <span class="stat__label">{{ auth()->user()->is_admin ? 'Sesi permainan' : 'Sesi milikmu' }}</span>
        </a>
        @if (auth()->user()->is_admin)
            <div class="stat stat--character">
                <span class="stat__num" data-stat="users"><span class="sk sk--num" aria-hidden="true"></span></span><span class="stat__label">Pengguna</span>
            </div>
        @endif
    </div>

    <div class="grid-2 grid-2--wide-left">
        <div class="panel chart-panel">
            <div class="panel__head">
                <h2 class="panel__sub">Sesi per Hari</h2>
                <span class="muted small">14 hari terakhir</span>
            </div>
            <div class="chart" data-chart="days"><span class="sk sk--block" style="aspect-ratio:640/240"></span></div>
            <div class="legend">
                <span><i class="dot dot--item"></i>Selesai</span>
                <span><i class="dot dot--action"></i>Gagal</span>
                <span><i class="dot dot--place"></i>Berjalan</span>
            </div>
        </div>
        <div class="panel chart-panel">
            <h2 class="panel__sub">Sebaran Ending</h2>
            <div class="chart chart--donut" data-chart="endings"><span class="sk sk--donut"></span><span class="sk-lines"><span class="sk sk--line"></span><span class="sk sk--line"></span><span class="sk sk--line"></span></span></div>
        </div>
    </div>

    <div class="panel chart-panel">
        <div class="panel__head">
            <h2 class="panel__sub">Misi Paling Sering Gagal</h2>
            <span class="muted small">dari hasil misi yang dikirim aplikasi</span>
        </div>
        <div class="chart" data-chart="hardest">@for ($i = 0; $i < 4; $i++)<span class="sk sk--line sk--bar" style="width:{{ [92, 78, 64, 50][$i] }}%"></span>@endfor</div>
    </div>

    <div class="grid-2">
        <div class="panel">
            <h2 class="panel__sub">Hasil Sesi</h2>
            <div class="bars" data-bars="sessions_by_status">@for ($i = 0; $i < 3; $i++)<span class="sk sk--line sk--bar"></span>@endfor</div>
            <h3>Ending</h3>
            <div class="bars" data-bars="sessions_by_ending">@for ($i = 0; $i < 3; $i++)<span class="sk sk--line sk--bar"></span>@endfor</div>
        </div>
        <div class="panel">
            <h2 class="panel__sub">Isi Game</h2>
            <div class="bars" data-bars="missions_by_category">@for ($i = 0; $i < 3; $i++)<span class="sk sk--line sk--bar"></span>@endfor</div>
            <h3>Kartu per jenis</h3>
            <div class="bars" data-bars="cards_by_type">@for ($i = 0; $i < 3; $i++)<span class="sk sk--line sk--bar"></span>@endfor</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head">
            <h2>Sesi Terbaru</h2>
            <a href="{{ route('panel.sessions') }}">Lihat semua &rarr;</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Kode</th><th>Regu</th><th>Status</th><th>Ending</th><th>Pos</th><th>Clue</th><th>Mulai</th></tr>
                </thead>
                <tbody data-rows></tbody>
            </table>
        </div>
    </div>
</div>
@include('panel._scripts')
@endsection
