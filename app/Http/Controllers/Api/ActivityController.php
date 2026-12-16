<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

/** GET /api/activity — log aktivitas (khusus admin) ?action=&subject=&q= */
class ActivityController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request)
    {
        $action = (string) $request->query('action', '');
        $subject = (string) $request->query('subject', '');
        $search = trim((string) $request->query('q'));

        $logs = ActivityLog::query()
            ->with('user:id,name,email,is_admin')
            ->when(array_key_exists($action, ActivityLog::ACTIONS), fn ($q) => $q->where('action', $action))
            ->when(array_key_exists($subject, ActivityLog::SUBJECTS), fn ($q) => $q->where('subject_type', $subject))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('subject_label', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))))
            ->latest('created_at')->latest('id')
            ->paginate($this->perPage($request, 20));

        $items = $logs->getCollection()->map(fn (ActivityLog $l) => [
            'id'            => $l->id,
            'action'        => $l->action,
            'action_label'  => ActivityLog::ACTIONS[$l->action] ?? $l->action,
            'subject_type'  => $l->subject_type,
            'subject_label' => $l->subject_type ? (ActivityLog::SUBJECTS[$l->subject_type] ?? $l->subject_type) : null,
            'subject_id'    => $l->subject_id,
            'subject_name'  => $l->subject_label,
            'changes'       => $l->changes,
            'user'          => $l->user ? ['id' => $l->user->id, 'name' => $l->user->name, 'is_admin' => (bool) $l->user->is_admin] : null,
            'ip'            => $l->ip,
            'created_at'    => $l->created_at?->toIso8601String(),
        ]);

        return $this->ok($items, 'Log aktivitas.', 200, [
            'current_page' => $logs->currentPage(),
            'last_page'    => $logs->lastPage(),
            'per_page'     => $logs->perPage(),
            'total'        => $logs->total(),
        ]);
    }
}
