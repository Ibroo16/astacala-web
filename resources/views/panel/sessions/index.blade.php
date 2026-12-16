@extends('layouts.app')

@section('title', 'Sesi Permainan')

@section('content')
<div class="container" data-page="sessions-index" data-admin="{{ auth()->user()->is_admin ? 1 : 0 }}" data-show-url="{{ url('/panel/sessions') }}">
    @include('panel._nav')

    <div class="page-head">
        <div>
            <h1>Riwayat Sesi Permainan</h1>
            <p class="muted" data-info><span class="sk sk--word" style="width:9rem"></span></p>
        </div>
    </div>

    <form class="toolbar panel-filter" data-filter>
        <select name="status" aria-label="Status">
            <option value="">Semua status</option>
            @foreach (\App\Models\GameSession::STATUSES as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
        <input type="search" name="q" placeholder="Cari kode sesi atau nama regu…">
        <button type="submit" class="btn btn--ghost btn--sm">Cari</button>
    </form>

    <div class="panel panel--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th><th>Regu</th>
                        @if (auth()->user()->is_admin)<th>Akun</th>@endif
                        <th>Status</th><th>Ending</th><th>Pos</th><th>Stamina</th><th>Clue</th><th>Misi</th><th>Mulai</th><th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody data-rows></tbody>
            </table>
        </div>
    </div>
    <nav class="pagination" data-pager></nav>
</div>
@include('panel._scripts')
@endsection
