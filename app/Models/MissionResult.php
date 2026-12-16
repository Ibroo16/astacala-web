<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class MissionResult extends Model
{
    use LogsActivity;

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

    /** Hasil misi hanya dicatat saat dihapus (pengiriman dari mobile terlalu sering) */
    protected function shouldLogActivity(string $event): bool
    {
        return $event === 'deleted';
    }

    public function activityLabel(): string
    {
        return 'Hasil ' . ($this->mission?->title ?? 'misi') . ' · ' . ($this->session?->code ?? 'sesi #' . $this->game_session_id);
    }
}
