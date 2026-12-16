@extends('layouts.app')

@section('title', 'Kelola Misi')

@section('content')
<div class="container" data-page="missions-index" data-edit-url="{{ url('/panel/missions') }}">
    @include('panel._nav')

    <div class="page-head">
        <div>
            <h1>Kelola Misi</h1>
            <p class="muted" data-info><span class="sk sk--word" style="width:9rem"></span></p>
        </div>
        <a href="{{ route('panel.missions.create') }}" class="btn btn--gold">+ Tambah Misi</a>
    </div>

    <form class="toolbar panel-filter" data-filter>
        <select name="category" aria-label="Kategori">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Mission::CATEGORIES as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
        <input type="search" name="q" placeholder="Cari judul atau cerita misi…">
        <button type="submit" class="btn btn--ghost btn--sm">Cari</button>
    </form>

    <div class="panel panel--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Pos</th><th>Misi</th><th>Kategori</th><th>Interaksi AR</th><th>Stamina</th><th>Clue Card</th><th>Kartu terkait</th><th>Status</th><th class="right">Aksi</th></tr>
                </thead>
                <tbody data-rows></tbody>
            </table>
        </div>
    </div>
    <nav class="pagination" data-pager></nav>
</div>
@include('panel._scripts')
@endsection
