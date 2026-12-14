@extends('layouts.app')

@section('title', 'Galeri Kartu')

@section('content')
<div class="container">
    <div class="page-head">
        <div>
            <h1>Galeri Kartu</h1>
            <p class="muted">{{ $cards->total() }} kartu ditemukan</p>
        </div>
        @if (auth()->user()?->is_admin)
            <a href="{{ route('panel.cards.create') }}" class="btn btn--gold">+ Tambah Kartu</a>
        @endif
    </div>

    <div class="toolbar">
        <nav class="tabs">
            <a href="{{ route('cards.index', array_filter(['q' => $search])) }}" class="{{ $type === '' ? 'active' : '' }}">Semua</a>
            @foreach (\App\Models\Card::TYPES as $key => $label)
                <a href="{{ route('cards.index', array_filter(['type' => $key, 'q' => $search])) }}"
                   class="tab--{{ $key }} {{ $type === $key ? 'active' : '' }}">{{ ucfirst($key) }}</a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('cards.index') }}" class="search">
            @if ($type)
                <input type="hidden" name="type" value="{{ $type }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau penjelasan…">
            <button type="submit" class="btn btn--ghost btn--sm">Cari</button>
        </form>
    </div>

    @if ($cards->isEmpty())
        <div class="panel empty">
            <p>Tidak ada kartu yang cocok.</p>
            @if (auth()->user()?->is_admin)
                <a href="{{ route('panel.cards.create') }}" class="btn btn--gold">Tambah kartu baru</a>
            @endif
        </div>
    @else
        <div class="card-grid">
            @foreach ($cards as $card)
                @include('cards._tile', ['card' => $card])
            @endforeach
        </div>

        @include('partials.pagination', ['paginator' => $cards])
    @endif
</div>
@endsection
