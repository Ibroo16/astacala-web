<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionResult extends Model
{
    public const STATUSES = [
        'berhasil' => 'Berhasil',
        'gagal'    => 'Gagal',
        'dilewati' => 'Dilewati',
    ];

    protected $fillable = [
        'game_session_id', 'mission_id', 'status', 'score', 'stamina_change', 'clue_found', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'score'          => 'integer',
            'stamina_change' => 'integer',
            'clue_found'     => 'boolean',
        ];
    }

    public function session()
    {
        return $this->belongsTo(GameSession::class, 'game_session_id');
    }

    public function mission()
    {
        return $this->belongsTo(Mission::class);
    }
}
