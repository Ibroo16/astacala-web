<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Concerns\ManagesCards;
use App\Http\Controllers\Controller;
use App\Http\Resources\CardResource;
use App\Models\Card;
use Illuminate\Http\Request;

/**
 * REST API kartu.
 *   GET    /api/cards            daftar  (publik)  ?type=item&q=kompas&per_page=15&page=1
 *   GET    /api/cards/{id}       detail  (publik)
 *   POST   /api/cards            tambah  (admin)
 *   PUT    /api/cards/{id}       ubah    (admin)  — PATCH: field boleh sebagian
 *   DELETE /api/cards/{id}       hapus   (admin)
 */
class CardController extends Controller
{
    use ApiResponse, ManagesCards;

    public function index(Request $request)
    {
        $cards = $this->cardQuery((string) $request->query('type', ''), trim((string) $request->query('q')))
            ->with('user')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($cards, CardResource::class, 'Daftar kartu.');
    }

    public function show(Card $card)
    {
        return $this->ok($this->item(new CardResource($card->load('user'))), 'Detail kartu.');
    }

    public function store(Request $request)
    {
        $data = $this->validateCard($request);
        $data['user_id'] = $request->user()->id;
        $data['image']   = $this->uploadImage($request);

        $card = Card::create($data);

        return $this->created($this->item(new CardResource($card->load('user'))), 'Kartu berhasil ditambahkan.');
    }

    public function update(Request $request, Card $card)
    {
        // PUT = semua field wajib, PATCH = boleh sebagian
        $data = $this->validateCard($request, $this->isPatch($request));
        $data = $this->applyImageChange($request, $card, $data);

        $card->update($data);

        return $this->ok($this->item(new CardResource($card->fresh('user'))), 'Kartu berhasil diperbarui.');
    }

    public function destroy(Card $card)
    {
        $this->deleteImage($card);
        $card->delete();

        return $this->ok(null, 'Kartu berhasil dihapus.');
    }

    /** GET /api/card-types — jenis kartu + jumlahnya */
    public function types()
    {
        $counts = Card::selectRaw('type, COUNT(*) as total')->groupBy('type')->pluck('total', 'type');

        return $this->ok(collect(Card::TYPES)->map(fn ($label, $key) => [
            'type'  => $key,
            'label' => $label,
            'total' => (int) ($counts[$key] ?? 0),
        ])->values(), 'Jenis kartu.');
    }

    /** PATCH asli, atau POST dengan _method=PATCH (untuk upload file) */
    private function isPatch(Request $request): bool
    {
        return $request->isMethod('patch');
    }
}
