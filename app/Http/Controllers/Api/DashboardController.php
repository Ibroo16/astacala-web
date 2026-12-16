<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\GameSessionResource;
use App\Models\Card;
use App\Models\GameSession;
use App\Models\Mission;
use App\Models\MissionResult;
use App\Models\User;
use Illuminate\Http\Request;

/** GET /api/dashboard — ringkasan jumlah misi, kartu, sesi, dan data grafik */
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
            'sessions_per_day'    => $this->sessionsPerDay($sessions, (int) $request->query('days', 14)),
            'hardest_missions'    => $this->hardestMissions($sessions),
            'latest_sessions'     => GameSessionResource::collection(
                (clone $sessions)->with('user')->withCount('results')->latest('started_at')->latest('id')->take(5)->get()
            )->resolve(),
        ], 'Ringkasan dashboard.');
    }

    /** Jumlah sesi per hari (N hari terakhir), dipisah per status */
    private function sessionsPerDay($sessions, int $days): array
    {
        $days = max(7, min(60, $days));
        $from = now()->startOfDay()->subDays($days - 1);

        $rows = (clone $sessions)
            ->where('started_at', '>=', $from)
            ->selectRaw('DATE(started_at) as d, status, COUNT(*) as total')
            ->groupBy('d', 'status')
            ->get();

        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $from->copy()->addDays($i);
            $key = $date->toDateString();
            $day = $rows->where('d', $key);
            $out[] = [
                'date'     => $key,
                'label'    => $date->locale('id')->translatedFormat('j M'),
                'berjalan' => (int) $day->where('status', 'berjalan')->sum('total'),
                'selesai'  => (int) $day->where('status', 'selesai')->sum('total'),
                'gagal'    => (int) $day->where('status', 'gagal')->sum('total'),
                'total'    => (int) $day->sum('total'),
            ];
        }

        return $out;
    }

    /** Misi yang paling sering gagal (minimal sudah dimainkan sekali) */
    private function hardestMissions($sessions, int $limit = 6): array
    {
        $ids = (clone $sessions)->select('id');

        return MissionResult::query()
            ->whereIn('game_session_id', $ids)
            ->whereIn('status', ['berhasil', 'gagal'])
            ->selectRaw("mission_id, COUNT(*) as attempts, SUM(CASE WHEN status = 'gagal' THEN 1 ELSE 0 END) as fails")
            ->groupBy('mission_id')
            ->with('mission:id,title,pos')
            ->get()
            ->filter(fn ($r) => $r->mission)
            ->map(fn ($r) => [
                'mission_id' => $r->mission_id,
                'title'      => $r->mission->title,
                'pos'        => $r->mission->pos,
                'attempts'   => (int) $r->attempts,
                'fails'      => (int) $r->fails,
                'fail_rate'  => (int) round($r->fails / max(1, $r->attempts) * 100),
            ])
            ->sortByDesc(fn ($r) => [$r['fail_rate'], $r['fails']])
            ->take($limit)
            ->values()
            ->all();
    }
}
