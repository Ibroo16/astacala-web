<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Special Card (5 kartu) sesuai desain kartu tim.
 * Aman dijalankan berulang: kartu yang sudah ada (mungkin sudah diedit admin) tidak ditimpa.
 */
class SpecialCardSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@astacala.test')->value('id');

        $cards = [
            ['name' => 'Berbagi Aksi', 'image' => 'berbagi-aksi',
             'description' => 'Semangat tim di jalur pendakian: bantu rekan yang sedang kesulitan.',
             'effect' => 'Pilih 1 Action Card untuk diberikan ke teman.'],
            ['name' => 'Bebas Pilih Kartu', 'image' => 'bebas-pilih-kartu',
             'description' => 'Kesempatan langka: kamu boleh menentukan sendiri kartu yang diambil.',
             'effect' => 'Bebas memilih 1 kartu.'],
            ['name' => 'Langkah Cepat', 'image' => 'langkah-cepat',
             'description' => 'Jalur setapak yang landai membuat langkah regu lebih ringan.',
             'effect' => 'Maju 3 langkah.'],
            ['name' => 'Jalan Pintas', 'image' => 'jalan-pintas',
             'description' => 'Regu menemukan jalur pintas tersembunyi menuju pos berikutnya.',
             'effect' => 'Lompat ke pos berikutnya.'],
            ['name' => 'Salah Jalan', 'image' => 'salah-jalan',
             'description' => 'Papan penunjuk arah terbaca keliru, regu harus berbalik.',
             'effect' => 'Mundur 2 langkah.'],
        ];

        foreach ($cards as $c) {
            Card::firstOrCreate(
                ['type' => 'special', 'name' => $c['name']],
                [
                    'user_id'     => $adminId,
                    'description' => $c['description'],
                    'effect'      => $c['effect'],
                    'image'       => 'images/cards/special-' . $c['image'] . '.jpg',
                ]
            );
        }
    }
}
