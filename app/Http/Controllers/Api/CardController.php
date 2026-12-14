<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ManagesCards;
use App\Http\Controllers\Controller;
use App\Http\Resources\CardResource;
use App\Models\Card;
use Illuminate\Http\Request;

/**
 * REST API kartu.
 *   GET    /api/cards            daftar (publik)  ?type=item&q=kompas&per_page=12&page=1
 *   GET    /api/cards/{id}       detail (publik)
 *   POST   /api/cards            tambah  (token)
 *   PUT    /api/cards/{id}       ubah    (token)  — PATCH juga bisa, field boleh sebagian
 *   DELETE /api/cards/{id}       hapus   (token)
 */
class CardController extends Controller
{
    use ManagesCards;

    public function index(Request $request)
    {
        $type    = (string) $request->query('type', '');
        $search  = trim((string) $request->query('q'));
        $perPage = min(max((int) $request->query('per_page', 12), 1), 100);

        $cards = $this->cardQuery($type, $search)
            ->with('user')
            ->paginate($perPage)
            ->withQueryString();

        return CardResource::collection($cards);
    }

    public function show(Card $card)
    {
        return new CardResource($card->load('user'));
    }

    public function store(Request $request)
    {
        $data = $this->validateCard($request);
        $data['user_id'] = $request->user()->id;
        $data['image']   = $this->uploadImage($request);

        $card = Card::create($data);

        return (new CardResource($card->load('user')))
            ->additional(['message' => 'Kartu berhasil ditambahkan.'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Card $card)
    {
        // PUT = semua field wajib, PATCH = boleh sebagian
        $data = $this->validateCard($request, $request->isMethod('patch'));
        $data = $this->applyImageChange($request, $card, $data);

        $card->update($data);

        return (new CardResource($card->fresh('user')))
            ->additional(['message' => 'Kartu berhasil diperbarui.']);
    }

    public function destroy(Card $card)
    {
        $this->deleteImage($card);
        $card->delete();

        return response()->json(['message' => 'Kartu berhasil dihapus.']);
    }

    /** GET /api/card-types — daftar jenis kartu + jumlahnya */
    public function types()
    {
        $counts = Card::selectRaw('type, COUNT(*) as total')->groupBy('type')->pluck('total', 'type');

        $types = collect(Card::TYPES)->map(fn ($label, $key) => [
            'type'  => $key,
            'label' => $label,
            'total' => (int) ($counts[$key] ?? 0),
        ])->values();

        return response()->json(['data' => $types]);
    }
}
