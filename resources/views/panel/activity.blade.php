@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="container" data-page="activity-index">
    @include('panel._nav')

    <div class="page-head">
        <div>
            <h1>Log Aktivitas</h1>
            <p class="muted" data-info><span class="sk sk--word" style="width:9rem"></span></p>
        </div>
    </div>

    <form class="toolbar panel-filter" data-filter>
        <select name="action" aria-label="Aksi">
            <option value="">Semua aksi</option>
            @foreach (\App\Models\ActivityLog::ACTIONS as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
        <select name="subject" aria-label="Jenis data">
            <option value="">Semua data</option>
            @foreach (\App\Models\ActivityLog::SUBJECTS as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
        <input type="search" name="q" placeholder="Cari nama data atau pengguna…">
        <button type="submit" class="btn btn--ghost btn--sm">Cari</button>
    </form>

    <div class="panel panel--flush">
        <div class="table-wrap">
            <table class="table table--activity">
                <thead>
                    <tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Data</th><th>Perubahan</th><th>IP</th></tr>
                </thead>
                <tbody data-rows></tbody>
            </table>
        </div>
    </div>
    <div class="pagination" data-pager></div>
    <p class="muted small api-note">Dicatat otomatis setiap ada data yang ditambah, diubah, atau dihapus, serta setiap login. Log lebih dari 180 hari dihapus otomatis (<code>php artisan model:prune</code>). Sumber: <code>GET /api/activity</code></p>
</div>
@include('panel._scripts')
@endsection
