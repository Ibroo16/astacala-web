@extends('layouts.app')

@section('title', 'Detail Sesi')

@section('content')
<div class="container" data-page="session-show" data-id="{{ $id }}" data-admin="{{ auth()->user()->is_admin ? 1 : 0 }}" data-back="{{ route('panel.sessions') }}" data-board="{{ asset('images/board.jpg') }}">
    @include('panel._nav')

    <p class="crumbs"><a href="{{ route('panel.sessions') }}">Sesi Permainan</a> / <span data-crumb>…</span></p>

    <div class="session-head panel" data-summary>
        <div class="sk-head" aria-hidden="true"><span class="sk sk--line" style="width:22%"></span><span class="sk sk--title" style="width:45%"></span><span class="sk sk--line" style="width:30%"></span></div>
    </div>

    <div class="panel">
        <div class="panel__head">
            <h2>Jejak Perjalanan</h2>
            <div class="legend">
                <span><i class="dot dot--item"></i>Berhasil</span>
                <span><i class="dot dot--action"></i>Gagal</span>
                <span><i class="dot" style="background:#b8a27a"></i>Belum</span>
            </div>
        </div>
        <div data-trail><span class="sk sk--block" style="aspect-ratio:1400/1008;max-height:460px"></span></div>
    </div>

    <div class="grid-2 grid-2--wide-left">
        <div class="panel">
            <div class="panel__head">
                <h2>Hasil Misi</h2>
                <span class="muted small" data-results-info></span>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Pos</th><th>Misi</th><th>Hasil</th><th>Skor</th><th>Stamina</th><th>Clue</th><th>Waktu</th>
                            @if (auth()->user()->is_admin)<th class="right">Aksi</th>@endif</tr>
                    </thead>
                    <tbody data-rows></tbody>
                </table>
            </div>
        </div>

        @if (auth()->user()->is_admin)
            <div class="panel">
                <h2 class="panel__sub">Ubah Status Sesi</h2>
                <form class="form" data-session-form novalidate>
                    <div class="alert alert--error" data-form-alert hidden></div>
                    <label class="field">
                        <span>Status</span>
                        <select name="status" data-options="session_statuses"></select>
                        <small class="error" data-error-for="status"></small>
                    </label>
                    <label class="field">
                        <span>Ending</span>
                        <select name="ending" data-options="endings" data-empty="— belum ada —"></select>
                        <small class="error" data-error-for="ending"></small>
                    </label>
                    <div class="form-row">
                        <label class="field field--grow"><span>Pos</span><input type="number" name="current_pos" min="0" max="50"></label>
                        <label class="field field--grow"><span>Stamina</span><input type="number" name="stamina" min="0" max="100"></label>
                        <label class="field field--grow"><span>Clue</span><input type="number" name="clues_collected" min="0" max="3"></label>
                    </div>
                    <small class="error" data-error-for="current_pos"></small>
                    <small class="error" data-error-for="stamina"></small>
                    <small class="error" data-error-for="clues_collected"></small>
                    <label class="field">
                        <span>Catatan</span>
                        <textarea name="notes" rows="2" maxlength="2000"></textarea>
                    </label>
                    <div class="actions">
                        <button type="submit" class="btn btn--gold" data-submit>Simpan</button>
                        <button type="button" class="btn btn--red" data-delete="/sessions/{{ $id }}" data-redirect="{{ route('panel.sessions') }}">Hapus Sesi</button>
                    </div>
                    <p class="muted small api-note">Lewat <code>PATCH /api/sessions/{{ $id }}</code></p>
                </form>
            </div>
        @endif
    </div>
</div>
@include('panel._scripts')
@push('scripts')
    <script src="{{ asset('js/trailmap.js') }}?v={{ filemtime(public_path('js/trailmap.js')) }}"></script>
@endpush
@endsection
