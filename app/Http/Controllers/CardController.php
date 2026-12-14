<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesCards;
use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    use ManagesCards;

    /** READ: daftar kartu + filter jenis + pencarian */
    public function index(Request $request)
    {
        $type   = (string) $request->query('type', '');
        $search = trim((string) $request->query('q'));

        $cards = $this->cardQuery($type, $search)
            ->paginate(12)
            ->withQueryString();

        return view('cards.index', compact('cards', 'type', 'search'));
    }

    /** CREATE: form tambah kartu */
    public function create(Request $request)
    {
        $type = $request->query('type');
        $card = new Card(['type' => array_key_exists((string) $type, Card::TYPES) ? $type : 'item']);

        return view('cards.create', compact('card'));
    }

    /** CREATE: simpan kartu baru */
    public function store(Request $request)
    {
        $data = $this->validateCard($request);
        $data['user_id'] = $request->user()->id;
        $data['image']   = $this->uploadImage($request);

        $card = Card::create($data);

        return redirect()->route('cards.show', $card)
            ->with('success', "Kartu \"{$card->name}\" berhasil ditambahkan.");
    }

    /** READ: detail satu kartu */
    public function show(Card $card)
    {
        $card->load('user');

        return view('cards.show', compact('card'));
    }

    /** UPDATE: form edit kartu */
    public function edit(Card $card)
    {
        return view('cards.edit', compact('card'));
    }

    /** UPDATE: simpan perubahan */
    public function update(Request $request, Card $card)
    {
        $data = $this->validateCard($request);
        $data = $this->applyImageChange($request, $card, $data);

        $card->update($data);

        return redirect()->route('cards.show', $card)
            ->with('success', "Kartu \"{$card->name}\" berhasil diperbarui.");
    }

    /** DELETE: hapus kartu */
    public function destroy(Card $card)
    {
        $name = $card->name;
        $this->deleteImage($card);
        $card->delete();

        return redirect()->route('cards.index')
            ->with('success', "Kartu \"{$name}\" sudah dihapus.");
    }
}
