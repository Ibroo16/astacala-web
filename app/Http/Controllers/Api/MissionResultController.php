<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\MissionResultResource;
use App\Models\GameSession;
use App\Models\MissionResult;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Hasil misi dalam satu sesi.
 *   POST   /api/sessions/{id}/results   simpan hasil misi (pemilik sesi / admin)
 *   DELETE /api/results/{id}            hapus hasil misi (admin)
 */
class MissionResultController extends Controller
{
    use ApiResponse;

    public function store(Request $request, GameSession $session)
    {
        $user = $request->user();
        if (! $user->is_admin && $session->user_id !== $user->id) {
            abort(403, 'Kamu tidak punya akses ke sesi ini.');
        }

        $data = $request->validate([
            'mission_id'     => ['nullable', 'integer', 'exists:missions,id'],
            'status'         => ['required', Rule::in(array_keys(MissionResult::STATUSES))],
            'score'          => ['nullable', 'integer', 'between:0,1000'],
            'stamina_change' => ['nullable', 'integer', 'between:-20,20'],
            'clue_found'     => ['sometimes', 'boolean'],
            'notes'          => ['nullable', 'string', 'max:1000'],
        ]);
        $data['stamina_change'] ??= 0;

        $result = $session->results()->create($data);

        return $this->created($this->item(new MissionResultResource($result->load('mission.clueCard'))), 'Hasil misi tersimpan.');
    }

    public function destroy(MissionResult $result)
    {
        $result->delete();

        return $this->ok(null, 'Hasil misi dihapus.');
    }
}
