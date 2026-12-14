@extends('layouts.app')

@section('title', $card->name)

@section('content')
<div class="container">
    <p class="crumbs">
        <a href="{{ route('cards.index') }}">Galeri Kartu</a> /
        <a href="{{ route('cards.index', ['type' => $card->type]) }}">{{ ucfirst($card->type) }}</a> /
        <span>{{ $card->name }}</span>
    </p>

    <div class="detail">
        <div class="detail__img">
            <img src="{{ $card->image_url }}" alt="{{ $card->name }}">
        </div>

        <div class="panel detail__info">
            <span class="badge badge--{{ $card->type }}">{{ $card->type_label }}</span>
            <h1 class="detail__name">{{ $card->name }}</h1>
            @if ($card->rarity)
                <p class="stars stars--lg" title="{{ $card->rarity }} bintang">{{ $card->stars }}</p>
            @endif

            <h3>Penjelasan</h3>
            <p>{{ $card->description }}</p>

            @if ($card->ability)
                <h3>Special Ability</h3>
                <p><strong>{{ strtoupper($card->ability) }}</strong></p>
            @endif

            @if ($card->effect)
                <h3>{{ $card->type === 'character' ? 'Kemampuan' : 'Efek' }}</h3>
                <p>{{ $card->effect }}</p>
            @endif

            @if (! is_null($card->stamina_cost))
                <p class="cost">Biaya: {{ $card->stamina_cost }} Stamina</p>
            @endif

            <p class="muted small">
                Dibuat oleh {{ $card->user->name ?? '—' }} &middot;
                diperbarui {{ $card->updated_at->diffForHumans() }}
            </p>

            @auth
                <div class="actions">
                    <a href="{{ route('cards.edit', $card) }}" class="btn btn--gold">Edit Kartu</a>
                    @include('cards._delete', ['card' => $card, 'deleteLabel' => 'Hapus Kartu'])
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
