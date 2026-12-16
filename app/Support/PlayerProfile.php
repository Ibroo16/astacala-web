<?php

namespace App\Support;

use App\Models\GameSession;
use App\Models\MissionResult;
use App\Models\User;

/**
 * Statistik pribadi + badge pencapaian seorang pemain.
 * Semua dihitung dari sesi permainan & hasil misi yang dikirim aplikasi mobile.
 */
class PlayerProfile
{
    /** Gelar berdasarkan jumlah badge yang sudah didapat */
    public const RANKS = [
        0 => 'Pendaki Pemula',
        2 => 'Penjelajah Rimba',
        4 => 'Pemandu Jalur',
        6 => 'Penjaga Puncak',
        9 => 'Legenda Gunung',
    ];

    public static function for(User $user): array
    {
        $sessions = GameSession::where('user_id', $user->id)->orderBy('started_at')->orderBy('id')->get();
        $results = MissionResult::whereIn('game_session_id', $sessions->pluck('id'))->get();

        $finished = $sessions->where('status', 'selesai');
        $durations = $finished
            ->filter(fn ($s) => $s->started_at && $s->finished_at)
            ->map(fn ($s) => max(0, $s->started_at->diffInMinutes($s->finished_at)));

        $success = $results->where('status', 'berhasil')->count();
        $failed = $results->where('status', 'gagal')->count();
        $played = $success + $failed;

        $stats = [
            'sessions_total'    => $sessions->count(),
            'sessions_finished' => $finished->count(),
            'sessions_failed'   => $sessions->where('status', 'gagal')->count(),
            'good_endings'      => $sessions->where('ending', 'good')->count(),
            'summits'           => $sessions->whereIn('ending', ['good', 'neutral'])->count(),
            'clues_total'       => (int) $sessions->sum('clues_collected'),
            'best_clues'        => (int) ($sessions->max('clues_collected') ?? 0),
            'missions_success'  => $success,
            'missions_failed'   => $failed,
            'success_rate'      => $played ? (int) round($success / $played * 100) : 0,
            'best_stamina'      => (int) ($finished->max('stamina') ?? 0),
            'fastest_minutes'   => $durations->isNotEmpty() ? (int) $durations->min() : null,
            'play_minutes'      => (int) $durations->sum(),
        ];

        // Pantang menyerah: pernah gagal, lalu memulai sesi lagi sesudahnya
        $bounceBack = 0;
        $firstFail = $sessions->firstWhere('status', 'gagal');
        if ($firstFail) {
            $bounceBack = $sessions->filter(fn ($s) => $s->id !== $firstFail->id
                && $s->started_at && $firstFail->started_at && $s->started_at->gt($firstFail->started_at))->isNotEmpty() ? 1 : 0;
        }

        $fast = $stats['fastest_minutes'];
        $defs = [
            ['langkah-pertama', 'Langkah Pertama', 'Mulai sesi permainan pertama.', 'boot', $stats['sessions_total'], 1],
            ['penakluk-puncak', 'Penakluk Puncak', 'Capai Puncak Abadi (Good atau Neutral Ending).', 'peak', $stats['summits'], 1],
            ['pengungkap-misteri', 'Pengungkap Misteri', 'Raih True / Good Ending.', 'star', $stats['good_endings'], 1],
            ['pengumpul-clue', 'Pengumpul Clue', 'Kumpulkan 3 Clue Card dalam satu sesi.', 'clue', $stats['best_clues'], 3],
            ['ahli-misi', 'Ahli Misi', 'Selesaikan 10 misi dengan berhasil.', 'target', $stats['missions_success'], 10],
            ['stamina-baja', 'Stamina Baja', 'Selesaikan sesi dengan sisa stamina 8 atau lebih.', 'heart', $stats['best_stamina'], 8],
            ['pendaki-kilat', 'Pendaki Kilat', 'Selesaikan satu sesi dalam 30 menit atau kurang.', 'bolt', $fast !== null && $fast <= 30 ? 1 : 0, 1],
            ['pendaki-setia', 'Pendaki Setia', 'Mainkan 5 sesi permainan.', 'tent', $stats['sessions_total'], 5],
            ['pantang-menyerah', 'Pantang Menyerah', 'Main lagi setelah pernah gagal di gunung.', 'flag', $bounceBack, 1],
        ];

        $badges = array_map(fn ($d) => [
            'key'         => $d[0],
            'name'        => $d[1],
            'description' => $d[2],
            'icon'        => $d[3],
            'progress'    => min($d[4], $d[5]),
            'target'      => $d[5],
            'earned'      => $d[4] >= $d[5],
        ], $defs);

        $earned = count(array_filter($badges, fn ($b) => $b['earned']));
        $rank = collect(self::RANKS)->filter(fn ($name, $min) => $earned >= $min)->last();
        $next = collect(self::RANKS)->filter(fn ($name, $min) => $min > $earned)->keys()->first();

        return [
            'stats'  => $stats,
            'badges' => $badges,
            'rank'   => [
                'title'        => $rank,
                'earned'       => $earned,
                'total'        => count($badges),
                'next_title'   => $next !== null ? self::RANKS[$next] : null,
                'next_at'      => $next,
            ],
        ];
    }
}
