<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\GameSessionResource;
use App\Models\GameSession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Sesi permainan dari aplikasi mobile.
 *   GET    /api/sessions          admin: semua sesi, pemain: sesi miliknya  ?status=selesai&q=SES-
 *   POST   /api/sessions          mobile membuat sesi baru (login)
 *   GET    /api/sessions/{id}     detail + hasil misi (pemilik / admin)
 *   PUT    /api/sessions/{id}     perbarui status sesi (pemilik / admin) — PATCH juga bisa
 *   DELETE /api/sessions/{id}     hapus (admin)
 */
class GameSessionController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $user   = $request->user();
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q'));

        $sessions = GameSession::query()
            ->with('user')
            ->withCount('results')
            ->when(! $user->is_admin, fn ($q) => $q->where('user_id', $user->id))
            ->when(array_key_exists($status, GameSession::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('code', 'like', "%{$search}%")
                ->orWhere('team_name', 'like', "%{$search}%")))
            ->latest('started_at')
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($sessions, GameSessionResource::class, 'Riwayat sesi permainan.');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        $session = GameSession::create($data)->refresh(); // ambil nilai bawaan dari database (status, stamina, ...)

        return $this->created($this->item(new GameSessionResource($session->load('user'))), 'Sesi permainan dimulai.');
    }

    public function show(Request $request, GameSession $session)
    {
        $this->authorizeSession($request, $session);

        return $this->ok(
            $this->item(new GameSessionResource($session->load(['user', 'results.mission.clueCard'])->loadCount('results'))),
            'Detail sesi permainan.'
        );
    }

    public function update(Request $request, GameSession $session)
    {
        $this->authorizeSession($request, $session);

        $data = $this->validated($request, true);

        // otomatis isi waktu selesai saat status berubah jadi selesai/gagal
        if (isset($data['status']) && $data['status'] !== 'berjalan' && ! $session->finished_at && ! isset($data['finished_at'])) {
            $data['finished_at'] = now();
        }

        $session->update($data);

        return $this->ok(
            $this->item(new GameSessionResource($session->fresh(['user', 'results.mission.clueCard'])->loadCount('results'))),
            'Sesi permainan diperbarui.'
        );
    }

    public function destroy(GameSession $session)
    {
        $session->delete();

        return $this->ok(null, 'Sesi permainan dihapus.');
    }

    /** Pemain hanya boleh mengakses sesi miliknya sendiri */
    private function authorizeSession(Request $request, GameSession $session): void
    {
        $user = $request->user();
        if (! $user->is_admin && $session->user_id !== $user->id) {
            abort(403, 'Kamu tidak punya akses ke sesi ini.');
        }
    }

    /** Semua field opsional: mobile cukup mengirim yang berubah */
    private function validated(Request $request, bool $partial = false): array
    {
        return $request->validate([
            'team_name'       => ['nullable', 'string', 'max:100'],
            'players'         => ['nullable', 'array', 'max:4'],
            'players.*.name'  => ['required', 'string', 'max:50'],
            'players.*.role'  => ['nullable', Rule::in(array_keys(GameSession::ROLES))],
            'status'          => ['sometimes', Rule::in(array_keys(GameSession::STATUSES))],
            'ending'          => ['nullable', Rule::in(array_keys(GameSession::ENDINGS))],
            'current_pos'     => ['sometimes', 'integer', 'between:0,50'],
            'stamina'         => ['sometimes', 'integer', 'between:0,100'],
            'clues_collected' => ['sometimes', 'integer', 'between:0,3'],
            'started_at'      => ['sometimes', 'nullable', 'date'],
            'finished_at'     => ['sometimes', 'nullable', 'date'],
            'notes'           => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
