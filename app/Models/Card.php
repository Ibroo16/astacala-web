<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use LogsActivity;

    /** Jenis kartu yang tersedia => label tampilan */
    public const TYPES = [
        'character' => 'Character Card',
        'item'      => 'Item Card',
        'place'     => 'Place Card',
        'action'    => 'Action Card',
        'special'   => 'Special Card',
        'clue'      => 'Story/Clue Card',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'rarity',
        'description',
        'ability',
        'effect',
        'stamina_cost',
        'clue_number',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'rarity'       => 'integer',
            'stamina_cost' => 'integer',
            'clue_number'  => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Misi yang memberikan Clue Card ini */
    public function clueMissions()
    {
        return $this->hasMany(Mission::class, 'clue_card_id');
    }

    public function missions()
    {
        return $this->hasMany(Mission::class);
    }

    /** Label jenis kartu, contoh: "Item Card" */
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    /** URL gambar kartu, atau gambar punggung kartu jika belum ada */
    public function getImageUrlAttribute(): string
    {
        return asset($this->image ?: 'images/cards/card-back.jpg');
    }

    /** Bintang rarity dalam bentuk teks, contoh: ★★★☆☆ */
    public function getStarsAttribute(): string
    {
        if (! $this->rarity) {
            return '';
        }

        return str_repeat('★', $this->rarity) . str_repeat('☆', 5 - $this->rarity);
    }

    /** Apakah gambar ini hasil upload user (boleh dihapus dari disk) */
    public function hasUploadedImage(): bool
    {
        return $this->image && str_starts_with($this->image, 'uploads/');
    }
}
