<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\GameSessionResource;
use App\Models\Card;
use App\Models\GameSession;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Http\Request;

/** GET /api/dashboard — ringkasan jumlah misi, kartu, dan sesi */
class DashboardController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request)
    {
        $user = $request->user();
        $sessions = GameSession::query()->when(! $user->is_admin, fn ($q) => $q->where('user_id', $user->id));

        $countBy = fn ($query, string $column, array $keys) => collect($keys)
            ->mapWithKeys(fn ($label, $key) => [$key => 0])
            ->merge((clone $query)->selectRaw("$column as k, COUNT(*) as total")->groupBy($column)->pluck('total', 'k')
                ->filter(fn ($v, $k) => $k !== null && $k !== '')->map(fn ($v) => (int) $v));

        return $this->ok([
            'totals' => [
                'missions' => Mission::count(),
                'cards'    => Card::count(),
                'sessions' => (clone $sessions)->count(),
                'users'    => $user->is_admin ? User::count() : null,
            ],
            'cards_by_type'       => $countBy(Card::query(), 'type', Card::TYPES),
            'missions_by_category'=> $countBy(Mission::query(), 'category', Mission::CATEGORIES),
            'sessions_by_status'  => $countBy($sessions, 'status', GameSession::STATUSES),
            'sessions_by_ending'  => $countBy((clone $sessions)->whereNotNull('ending'), 'ending', GameSession::ENDINGS),
            'latest_sessions'     => GameSessionResource::collection(
                (clone $sessions)->with('user')->withCount('results')->latest('started_at')->latest('id')->take(5)->get()
            )->resolve(),
        ], 'Ringkasan dashboard.');
    }
}
