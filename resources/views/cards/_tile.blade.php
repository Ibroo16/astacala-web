<a href="{{ route('cards.show', $card) }}" class="tile tile--{{ $card->type }}">
    <div class="tile__img">
        <img src="{{ $card->image_url }}" alt="{{ $card->name }}" loading="lazy">
    </div>
    <div class="tile__body">
        <span class="badge badge--{{ $card->type }}">{{ ucfirst($card->type) }}</span>
        <h3>{{ $card->name }}</h3>
        @if ($card->type === 'clue' && $card->clue_number)
            <span class="clue-tag">🗝️ Clue {{ $card->clue_number }} / 3</span>
        @endif
        @if ($card->rarity)
            <span class="stars" title="{{ $card->rarity }} bintang">{{ $card->stars }}</span>
        @endif
    </div>
</a>
