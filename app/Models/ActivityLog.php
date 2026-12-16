<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    use Prunable;

    public const UPDATED_AT = null;

    public const ACTIONS = [
        'created' => 'Menambah',
        'updated' => 'Mengubah',
        'deleted' => 'Menghapus',
        'login'   => 'Masuk',
    ];

    public const SUBJECTS = [
        'Card'          => 'Kartu',
        'Mission'       => 'Misi',
        'GameSession'   => 'Sesi',
        'MissionResult' => 'Hasil misi',
        'User'          => 'Akun',
    ];

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'subject_label', 'changes', 'ip', 'user_agent'];

    protected function casts(): array
    {
        return ['changes' => 'array', 'created_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Log lama (lebih dari 180 hari) dihapus oleh `php artisan model:prune` */
    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subDays(180));
    }

    /** Catat satu aktivitas. Tidak mencatat apa pun kalau tidak ada pengguna (mis. seeder). */
    public static function record(string $action, ?Model $subject = null, ?array $changes = null, ?User $user = null): ?self
    {
        $user ??= auth()->user();
        if (! $user) {
            return null;
        }
        $request = request();

        return static::create([
            'user_id'       => $user->id,
            'action'        => $action,
            'subject_type'  => $subject ? class_basename($subject) : null,
            'subject_id'    => $subject?->getKey(),
            'subject_label' => $subject && method_exists($subject, 'activityLabel') ? Str::limit($subject->activityLabel(), 147) : null,
            'changes'       => $changes ?: null,
            'ip'            => $request?->ip(),
            'user_agent'    => $request ? Str::limit((string) $request->userAgent(), 252) : null,
        ]);
    }
}
