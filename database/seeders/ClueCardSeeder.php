<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Story/Clue Card contoh (3 kartu) + menautkannya ke misi pemberi clue.
 * Aman dijalankan berulang: kartu yang sudah ada tidak ditimpa, dan misi yang
 * sudah punya Clue Card (misal diatur admin) tidak diubah.
 */
class ClueCardSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@astacala.test')->value('id');

        $clues = [
            [
                'clue_number' => 1,
                'name'        => 'Rol Film Tua',
                'description' => 'Rol film milik pendaki yang hilang. Foto terakhirnya memperlihatkan jalur menuju air terjun.',
                'image'       => 'images/cards/clue-1-rol-film.jpg',
                'mission'     => 'Film yang Tertinggal',
            ],
            [
                'clue_number' => 2,
                'name'        => 'Simbol di Batu',
                'description' => 'Goresan panah dan tanggal di batu tua: pendaki itu sengaja meninggalkan jejak arah.',
                'image'       => 'images/cards/clue-2-simbol-batu.jpg',
                'mission'     => 'Kode di Batu Tua',
            ],
            [
                'clue_number' => 3,
                'name'        => 'Kesaksian Raka',
                'description' => 'Raka Pratama melihat cahaya senter berkedip di dekat kawah pada malam badai.',
                'image'       => 'images/cards/clue-3-kesaksian-raka.jpg',
                'mission'     => 'Pesan Raka Pratama',
            ],
        ];

        foreach ($clues as $c) {
            $card = Card::firstOrCreate(
                ['type' => 'clue', 'name' => $c['name']],
                [
                    'user_id'     => $adminId,
                    'clue_number' => $c['clue_number'],
                    'description' => $c['description'],
                    'effect'      => 'Simpan kartu ini. Kumpulkan 3 Clue Card untuk membuka True / Good Ending.',
                    'image'       => $c['image'],
                ]
            );

            Mission::where('title', $c['mission'])
                ->whereNull('clue_card_id')
                ->update(['clue_card_id' => $card->id, 'gives_clue' => true]);
        }
    }
}
