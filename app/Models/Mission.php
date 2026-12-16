<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use LogsActivity;

    /** Kategori misi (sesuai rancangan: Gunung, Puzzle STEAM, Misteri) */
    public const CATEGORIES = [
        'gunung'  => 'Gunung',
        'puzzle'  => 'Puzzle STEAM',
        'misteri' => 'Misteri',
    ];

    /** Enam jenis interaksi AR */
    public const AR_TYPES = [
        'objek_visual'  => 'Objek Visual',
        'multimedia'    => 'Multimedia',
        'adegan'        => 'Berbasis Adegan',
        'dunia_360'     => 'Dunia 360°',
        'penanda_multi' => 'Penanda Multi',
        'foto_bingkai'  => 'Foto + Bingkai',
    ];

    protected $fillable = [
        'pos', 'title', 'category', 'ar_type', 'description', 'objective',
        'reward', 'stamina_cost', 'gives_clue', 'card_id', 'clue_card_id', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'pos'          => 'integer',
            'stamina_cost' => 'integer',
            'gives_clue'   => 'boolean',
            'is_active'    => 'boolean',
        ];
    }

    public function card()
    {
        return $this->belongsTo(Card::class);
    }

    /** Story/Clue Card yang didapat dari misi ini */
    public function clueCard()
    {
        return $this->belongsTo(Card::class, 'clue_card_id');
    }

    public function results()
    {
        return $this->hasMany(MissionResult::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function getArTypeLabelAttribute(): ?string
    {
        return $this->ar_type ? (self::AR_TYPES[$this->ar_type] ?? $this->ar_type) : null;
    }
}
