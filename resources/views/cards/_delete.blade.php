<form action="{{ route('cards.destroy', $card) }}" method="POST" class="inline"
      data-confirm="Hapus kartu &quot;{{ $card->name }}&quot;? Tindakan ini tidak bisa dibatalkan."
      onsubmit="return confirm(this.dataset.confirm);">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn--red btn--sm">{{ $deleteLabel ?? 'Hapus' }}</button>
</form>
