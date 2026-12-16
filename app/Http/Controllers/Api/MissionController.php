<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\MissionResource;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * REST API misi.
 *   GET    /api/missions          daftar  (publik)  ?category=gunung&q=kabut&active=1&per_page=15
 *   GET    /api/missions/{id}     detail  (publik)
 *   POST   /api/missions          tambah  (admin)
 *   PUT    /api/missions/{id}     ubah    (admin)  — PATCH: field boleh sebagian
 *   DELETE /api/missions/{id}     hapus   (admin)
 */
class MissionController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $category = (string) $request->query('category', '');
        $search   = trim((string) $request->query('q'));

        $missions = Mission::query()
            ->with(['card', 'clueCard'])
            ->when(array_key_exists($category, Mission::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->when($request->filled('active'), fn ($q) => $q->where('is_active', $request->boolean('active')))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")))
            ->orderBy('pos')
            ->orderBy('id')
            ->paginate($this->perPage($request, 50))
            ->withQueryString();

        return $this->paginated($missions, MissionResource::class, 'Daftar misi.');
    }

    public function show(Mission $mission)
    {
        return $this->ok($this->item(new MissionResource($mission->load(['card', 'clueCard']))), 'Detail misi.');
    }

    public function store(Request $request)
    {
        $mission = Mission::create($this->validated($request));

        return $this->created($this->item(new MissionResource($mission->load(['card', 'clueCard']))), 'Misi berhasil ditambahkan.');
    }

    public function update(Request $request, Mission $mission)
    {
        $mission->update($this->validated($request, $request->isMethod('patch')));

        return $this->ok($this->item(new MissionResource($mission->fresh(['card', 'clueCard']))), 'Misi berhasil diperbarui.');
    }

    public function destroy(Mission $mission)
    {
        $mission->delete();

        return $this->ok(null, 'Misi berhasil dihapus.');
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $req = $partial ? 'sometimes' : 'required';

        $data = $request->validate([
            'pos'          => [$req, 'integer', 'between:0,50'],
            'title'        => [$req, 'string', 'max:100'],
            'category'     => [$req, Rule::in(array_keys(Mission::CATEGORIES))],
            'ar_type'      => ['nullable', Rule::in(array_keys(Mission::AR_TYPES))],
            'description'  => [$req, 'string', 'max:2000'],
            'objective'    => ['nullable', 'string', 'max:2000'],
            'reward'       => ['nullable', 'string', 'max:1000'],
            'stamina_cost' => ['nullable', 'integer', 'between:0,10'],
            'gives_clue'   => ['sometimes', 'boolean'],
            'card_id'      => ['nullable', 'integer', 'exists:cards,id'],
            'clue_card_id' => ['nullable', 'integer', Rule::exists('cards', 'id')->where('type', 'clue')],
            'is_active'    => ['sometimes', 'boolean'],
        ]);

        // misi yang punya Clue Card otomatis "memberi clue"
        if (! empty($data['clue_card_id'])) {
            $data['gives_clue'] = true;
        }

        return $data;
    }
}
