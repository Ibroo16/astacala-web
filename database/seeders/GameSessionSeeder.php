<?php

namespace Database\Seeders;

use App\Models\GameSession;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Contoh riwayat sesi (seolah dikirim dari aplikasi mobile).
 * Hanya diisi kalau tabel sesi masih kosong, supaya data asli tidak tertimpa.
 */
class GameSessionSeeder extends Seeder
{
    public function run(): void
    {
        if (GameSession::exists()) {
            return;
        }

        $playerId = User::where('email', 'pemain@astacala.test')->value('id');
        $missions = Mission::orderBy('pos')->get()->keyBy('pos');
        $team = [
            ['name' => 'Rina', 'role' => 'pathfinder'],
            ['name' => 'Bima', 'role' => 'quartermaster'],
            ['name' => 'Sari', 'role' => 'chronicler'],
        ];

        $samples = [
            ['team_name' => 'Regu Elang', 'status' => 'selesai', 'ending' => 'good', 'current_pos' => 9,
             'stamina' => 4, 'clues_collected' => 3, 'days' => 3,
             'results' => [1 => 'berhasil', 2 => 'berhasil', 3 => 'berhasil', 4 => 'berhasil', 5 => 'gagal',
                           6 => 'berhasil', 7 => 'berhasil', 8 => 'berhasil', 9 => 'berhasil']],
            ['team_name' => 'Regu Kabut', 'status' => 'gagal', 'ending' => 'bad', 'current_pos' => 5,
             'stamina' => 0, 'clues_collected' => 1, 'days' => 1,
             'results' => [1 => 'berhasil', 2 => 'gagal', 3 => 'berhasil', 4 => 'berhasil', 5 => 'gagal']],
            ['team_name' => 'Regu Rajawali', 'status' => 'berjalan', 'ending' => null, 'current_pos' => 3,
             'stamina' => 7, 'clues_collected' => 0, 'days' => 0,
             'results' => [1 => 'berhasil', 2 => 'dilewati']],
        ];

        foreach ($samples as $s) {
            $start = now()->subDays($s['days'])->subHours(2);
            $session = GameSession::create([
                'user_id' => $playerId,
                'team_name' => $s['team_name'],
                'players' => $team,
                'status' => $s['status'],
                'ending' => $s['ending'],
                'current_pos' => $s['current_pos'],
                'stamina' => $s['stamina'],
                'clues_collected' => $s['clues_collected'],
                'started_at' => $start,
                'finished_at' => $s['status'] === 'berjalan' ? null : $start->copy()->addMinutes(55),
                'notes' => 'Data contoh',
            ]);

            foreach ($s['results'] as $pos => $status) {
                $mission = $missions[$pos] ?? null;
                $session->results()->create([
                    'mission_id' => $mission?->id,
                    'status' => $status,
                    'score' => $status === 'berhasil' ? 100 : ($status === 'gagal' ? 30 : 0),
                    'stamina_change' => $status === 'gagal' ? -2 : -1 * (int) ($mission?->stamina_cost ?? 0),
                    'clue_found' => $status === 'berhasil' && (bool) $mission?->gives_clue,
                ]);
            }
        }
    }
}
