@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="page-head">
        <div>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p class="muted">Ringkasan kartu boardgame Jejak di Atas Langit.</p>
        </div>
        <a href="{{ route('cards.create') }}" class="btn btn--gold">+ Tambah Kartu</a>
    </div>

    <div class="stats">
        <div class="stat">
            <span class="stat__num">{{ $totalCards }}</span>
            <span class="stat__label">Total kartu</span>
        </div>
        @foreach (\App\Models\Card::TYPES as $key => $label)
            <a href="{{ route('cards.index', ['type' => $key]) }}" class="stat stat--{{ $key }}">
                <span class="stat__num">{{ $counts[$key] ?? 0 }}</span>
                <span class="stat__label">{{ $label }}</span>
            </a>
        @endforeach
    </div>

    <div class="stats stats--small">
        <div class="stat"><span class="stat__num">{{ $myCards }}</span><span class="stat__label">Kartu buatanmu</span></div>
        <div class="stat"><span class="stat__num">{{ $totalUsers }}</span><span class="stat__label">Pengguna terdaftar</span></div>
    </div>

    <div class="panel">
        <div class="panel__head">
            <h2>Kartu Terbaru</h2>
            <a href="{{ route('cards.index') }}">Lihat semua &rarr;</a>
        </div>

        @if ($latest->isEmpty())
            <p class="muted">Belum ada kartu. <a href="{{ route('cards.create') }}">Tambah kartu pertama</a>.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Dibuat oleh</th>
                            <th>Diperbarui</th>
                            <th class="right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latest as $card)
                            <tr>
                                <td><img src="{{ $card->image_url }}" alt="" class="thumb"></td>
                                <td><a href="{{ route('cards.show', $card) }}"><strong>{{ $card->name }}</strong></a></td>
                                <td><span class="badge badge--{{ $card->type }}">{{ ucfirst($card->type) }}</span></td>
                                <td>{{ $card->user->name ?? '—' }}</td>
                                <td>{{ $card->updated_at->diffForHumans() }}</td>
                                <td class="right nowrap">
                                    <a href="{{ route('cards.edit', $card) }}" class="btn btn--ghost btn--sm">Edit</a>
                                    @include('cards._delete', ['card' => $card])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
