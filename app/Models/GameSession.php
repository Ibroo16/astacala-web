<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GameSession extends Model
{
    use LogsActivity;

    public const STATUSES = [
        'berjalan' => 'Berjalan',
        'selesai'  => 'Selesai',
        'gagal'    => 'Gagal',
    ];

    /** Tiga akhir cerita */
    public const ENDINGS = [
        'good'    => 'True / Good Ending',
        'neutral' => 'Neutral Ending',
        'bad'     => 'Bad Ending',
    ];

    /** Peran pemain */
    public const ROLES = [
        'pathfinder'    => 'Pathfinder',
        'quartermaster' => 'Quartermaster',
        'chronicler'    => 'Chronicler',
        'raka_pratama'  => 'Raka Pratama (NPC / pemain ke-4)',
    ];

    protected $fillable = [
        'code', 'user_id', 'team_name', 'players', 'status', 'ending',
        'current_pos', 'stamina', 'clues_collected', 'started_at', 'finished_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'players'         => 'array',
            'current_pos'     => 'integer',
            'stamina'         => 'integer',
            'clues_collected' => 'integer',
            'started_at'      => 'datetime',
            'finished_at'     => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Kode sesi dibuat otomatis, contoh: SES-7K2Q9A
        static::creating(function (GameSession $session) {
            if (! $session->code) {
                do {
                    $code = 'SES-' . strtoupper(Str::random(6));
                } while (static::where('code', $code)->exists());
                $session->code = $code;
            }
            $session->started_at ??= now();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function results()
    {
        return $this->hasMany(MissionResult::class)->latest('id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getEndingLabelAttribute(): ?string
    {
        return $this->ending ? (self::ENDINGS[$this->ending] ?? $this->ending) : null;
    }

    /** Sesi: catat saat dimulai, dihapus, atau diubah oleh admin (update rutin dari mobile tidak dicatat) */
    protected function shouldLogActivity(string $event): bool
    {
        return $event !== 'updated' || (bool) auth()->user()?->is_admin;
    }

    public function activityLabel(): string
    {
        return $this->code . ($this->team_name ? ' · ' . $this->team_name : '');
    }
}
