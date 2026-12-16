@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container" data-page="profile" data-show-url="{{ url('/panel/sessions') }}">
    @include('panel._nav')

    <div class="profile-hero panel">
        <div class="profile-hero__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="profile-hero__main">
            <span class="kicker" data-profile="role">{{ auth()->user()->role_label }}</span>
            <h1>{{ auth()->user()->name }}</h1>
            <p class="muted">{{ auth()->user()->email }} · bergabung <span data-profile="joined">…</span></p>
        </div>
        <div class="profile-rank">
            <span class="profile-rank__label">Gelar</span>
            <strong class="profile-rank__title" data-profile="rank">…</strong>
            <div class="progress"><span class="progress__fill" data-profile="rank-bar" style="width:0"></span></div>
            <span class="muted small" data-profile="rank-next"></span>
        </div>
    </div>

    <div class="stats stats--4">
        <div class="stat stat--action"><span class="stat__num" data-pstat="sessions_total">…</span><span class="stat__label">Sesi dimainkan</span></div>
        <div class="stat stat--item"><span class="stat__num" data-pstat="summits">…</span><span class="stat__label">Sampai puncak</span></div>
        <div class="stat stat--clue"><span class="stat__num" data-pstat="clues_total">…</span><span class="stat__label">Clue terkumpul</span></div>
        <div class="stat stat--place"><span class="stat__num" data-pstat="success_rate">…</span><span class="stat__label">Misi berhasil</span></div>
    </div>

    <div class="grid-2 grid-2--wide-left">
        <div class="panel">
            <div class="panel__head">
                <h2 class="panel__sub">Badge Pencapaian</h2>
                <span class="muted small" data-profile="badge-count"></span>
            </div>
            <div class="badges" data-badges><p class="muted small">Memuat badge…</p></div>
        </div>
        <div class="panel">
            <h2 class="panel__sub">Statistik Pribadi</h2>
            <dl class="pstats" data-pstats></dl>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head">
            <h2>Riwayat Sesi</h2>
            <a href="{{ route('panel.sessions') }}">Lihat semua &rarr;</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Kode</th><th>Regu</th><th>Status</th><th>Ending</th><th>Stamina</th><th>Clue</th><th>Misi</th><th>Mulai</th></tr>
                </thead>
                <tbody data-rows></tbody>
            </table>
        </div>
    </div>
</div>
@include('panel._scripts')
@endsection
