<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\GameSession;
use App\Models\Mission;
use App\Models\MissionResult;

/**
 * GET /api/options — daftar pilihan (jenis kartu, kategori misi, jenis AR, status, ending, peran).
 * Berguna untuk isi dropdown di aplikasi mobile & form web.
 */
class OptionsController extends Controller
{
    use ApiResponse;

    public function __invoke()
    {
        $list = fn (array $items) => collect($items)->map(fn ($label, $value) => compact('value', 'label'))->values();

        return $this->ok([
            'card_types'         => $list(Card::TYPES),
            'mission_categories' => $list(Mission::CATEGORIES),
            'ar_types'           => $list(Mission::AR_TYPES),
            'session_statuses'   => $list(GameSession::STATUSES),
            'endings'            => $list(GameSession::ENDINGS),
            'player_roles'       => $list(GameSession::ROLES),
            'result_statuses'    => $list(MissionResult::STATUSES),
            'cards'              => Card::orderBy('type')->orderBy('name')->get(['id', 'name', 'type']),
            'clue_cards'         => Card::where('type', 'clue')->orderBy('clue_number')->orderBy('name')->get()
                ->map(fn ($c) => ['value' => $c->id, 'label' => ($c->clue_number ? 'Clue '.$c->clue_number.' · ' : '').$c->name])
                ->values(),
        ], 'Daftar pilihan.');
    }
}
