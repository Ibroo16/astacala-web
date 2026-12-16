@extends('layouts.app')

@section('title', 'Kelola Kartu')

@section('content')
<div class="container" data-page="cards-index" data-public-url="{{ url('/cards') }}" data-edit-url="{{ url('/panel/cards') }}">
    @include('panel._nav')

    <div class="page-head">
        <div>
            <h1>Kelola Kartu</h1>
            <p class="muted" data-info><span class="sk sk--word" style="width:9rem"></span></p>
        </div>
        <a href="{{ route('panel.cards.create') }}" class="btn btn--gold">+ Tambah Kartu</a>
    </div>

    <form class="toolbar panel-filter" data-filter>
        <select name="type" aria-label="Jenis kartu">
            <option value="">Semua jenis</option>
            @foreach (\App\Models\Card::TYPES as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
        <input type="search" name="q" placeholder="Cari nama atau penjelasan…">
        <button type="submit" class="btn btn--ghost btn--sm">Cari</button>
    </form>

    <div class="panel panel--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th></th><th>Nama</th><th>Jenis</th><th>Rarity</th><th>Stamina</th><th>Diperbarui</th><th class="right">Aksi</th></tr>
                </thead>
                <tbody data-rows></tbody>
            </table>
        </div>
    </div>
    <nav class="pagination" data-pager></nav>
</div>
@include('panel._scripts')
@endsection
