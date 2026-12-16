<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesCards;
use App\Models\Card;
use Illuminate\Http\Request;

/** Galeri kartu publik. Tambah/ubah/hapus kartu ada di Panel (lewat REST API). */
class CardController extends Controller
{
    use ManagesCards;

    public function index(Request $request)
    {
        $type   = (string) $request->query('type', '');
        $search = trim((string) $request->query('q'));

        $cards = $this->cardQuery($type, $search)
            ->paginate(12)
            ->withQueryString();

        return view('cards.index', compact('cards', 'type', 'search'));
    }

    public function show(Card $card)
    {
        $card->load(['user', 'missions', 'clueMissions']);

        return view('cards.show', compact('card'));
    }
}
