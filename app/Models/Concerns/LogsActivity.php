<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * Catat otomatis tambah / ubah / hapus ke tabel activity_logs.
 * Model boleh menimpa shouldLogActivity() untuk menyaring event.
 */
trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                if (! $model->shouldLogActivity($event)) {
                    return;
                }
                $changes = null;
                if ($event === 'updated') {
                    $dirty = Arr::except($model->getChanges(), array_merge(['updated_at', 'created_at'], $model->getHidden()));
                    if (! $dirty) {
                        return;
                    }
                    $changes = [];
                    foreach ($dirty as $key => $new) {
                        $changes[$key] = ['old' => self::activityValue($model->getOriginal($key)), 'new' => self::activityValue($new)];
                    }
                }
                ActivityLog::record($event, $model, $changes);
            });
        }
    }

    protected function shouldLogActivity(string $event): bool
    {
        return true;
    }

    public function activityLabel(): string
    {
        return (string) ($this->name ?? $this->title ?? $this->code ?? ('#' . $this->getKey()));
    }

    private static function activityValue(mixed $v): mixed
    {
        if ($v instanceof \DateTimeInterface) {
            return $v->format('Y-m-d H:i');
        }
        if (is_array($v)) {
            $v = json_encode($v, JSON_UNESCAPED_UNICODE);
        }

        return is_string($v) ? Str::limit($v, 200) : $v;
    }
}
