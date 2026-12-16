<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Logika yang dipakai bersama oleh CardController (web) dan Api\CardController:
 * validasi, pencarian, serta upload/hapus gambar kartu.
 */
trait ManagesCards
{
    /** Query kartu dengan filter ?type= dan pencarian ?q= */
    protected function cardQuery(string $type, string $search)
    {
        return Card::query()
            ->when(array_key_exists($type, Card::TYPES), fn ($q) => $q->where('type', $type))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE type WHEN 'character' THEN 1 WHEN 'item' THEN 2 WHEN 'place' THEN 3 WHEN 'action' THEN 4 WHEN 'special' THEN 5 ELSE 6 END")
            ->orderBy('clue_number')
            ->orderBy('name');
    }

    /**
     * Validasi data kartu.
     * $partial = true untuk update sebagian (PATCH): field yang tidak dikirim tidak diwajibkan.
     */
    protected function validateCard(Request $request, bool $partial = false): array
    {
        $req = $partial ? 'sometimes' : 'required';

        $data = $request->validate([
            'type'         => [$req, Rule::in(array_keys(Card::TYPES))],
            'name'         => [$req, 'string', 'max:100'],
            'rarity'       => ['nullable', 'integer', 'between:1,5'],
            'description'  => [$req, 'string', 'max:2000'],
            'ability'      => ['nullable', 'string', 'max:100'],
            'effect'       => ['nullable', 'string', 'max:2000'],
            'stamina_cost' => ['nullable', 'integer', 'between:0,10'],
            'clue_number'  => ['nullable', 'integer', 'between:1,3'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['image']); // file ditangani terpisah

        // urutan clue hanya dipakai kartu berjenis "clue"
        $card = $request->route('card');
        $type = $data['type'] ?? ($card instanceof Card ? $card->type : null);
        if ($type !== null && $type !== 'clue') {
            $data['clue_number'] = null;
        }

        return $data;
    }

    /** Simpan gambar upload ke public/uploads/cards, kembalikan path relatif */
    protected function uploadImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $name = now()->format('YmdHis') . '-' . Str::random(6) . '.' . $file->extension();
        $file->move(public_path('uploads/cards'), $name);

        return 'uploads/cards/' . $name;
    }

    /** Hapus file gambar hasil upload (gambar bawaan tidak dihapus) */
    protected function deleteImage(Card $card): void
    {
        if ($card->hasUploadedImage()) {
            $path = public_path($card->image);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    /** Terapkan perubahan gambar saat update (ganti / hapus) ke array $data */
    protected function applyImageChange(Request $request, Card $card, array $data): array
    {
        if ($request->hasFile('image')) {
            $this->deleteImage($card);
            $data['image'] = $this->uploadImage($request);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($card);
            $data['image'] = null;
        }

        return $data;
    }
}
