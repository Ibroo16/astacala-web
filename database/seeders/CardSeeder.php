<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data awal kartu, diambil dari desain kartu "Jejak di Atas Langit".
 */
class CardSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@astacala.test')->value('id');

        $cards = [
            // ---------------- CHARACTER ----------------
            ['type' => 'character', 'name' => 'Jabran', 'image' => 'jabran',
             'description' => 'Guide. Ahli menavigasi jalur pegunungan yang sulit.',
             'ability' => 'Navigator Jalur Curam',
             'effect' => 'Memungkinkan tim melewati rute tebing dan pegunungan berbahaya tanpa terkena penalti stamina atau risiko longsor.'],
            ['type' => 'character', 'name' => 'Jackson', 'image' => 'jackson',
             'description' => 'Guide. Ahli membaca langit dan badai. Kalau dia ikut dalam regu, tim tidak mudah kena kartu "Badai".',
             'ability' => 'Badai Penjinak',
             'effect' => 'Mengurangi dampak kartu "Badai" sebesar 50% dan memberikan visibilitas aman untuk 3 giliran berikutnya.'],
            ['type' => 'character', 'name' => 'Jonathan', 'image' => 'jonathan',
             'description' => 'Guide. Ahli membaca langit dan badai. Kalau dia ikut dalam regu, tim tidak mudah kena kartu "Badai".',
             'ability' => 'Ramalan Cuaca',
             'effect' => 'Dapat mendeteksi perubahan cuaca 2 giliran lebih awal dan membelokkan rute perjalanan untuk menghindari rintangan alam.'],

            // ---------------- ITEM ----------------
            ['type' => 'item', 'name' => 'Tali Karmantel & Carabiner', 'rarity' => 2, 'image' => 'tali-karmantel',
             'description' => 'Digunakan untuk memanjat dan menyeberangi rintangan. Bisa juga menolong rekan yang terjatuh.'],
            ['type' => 'item', 'name' => 'Sepatu Gunung Kilat', 'rarity' => 4, 'image' => 'sepatu-gunung-kilat',
             'description' => 'Sepatu spesial yang membuat langkah lebih ringan dan cepat.',
             'effect' => 'Maju 2 petak ekstra dalam satu giliran.'],
            ['type' => 'item', 'name' => 'Peta & Kompas', 'rarity' => 2, 'image' => 'peta-kompas',
             'description' => 'Menunjukkan arah dan jalan yang benar. Pemain tidak akan tersesat di hutan berkabut.',
             'effect' => 'Petunjuk jalan dan arah.'],
            ['type' => 'item', 'name' => 'Trekking Pole', 'rarity' => 2, 'image' => 'trekking-pole',
             'description' => 'Menjaga keseimbangan di jalur licin dan menanjak.',
             'effect' => 'Mengurangi stamina yang terpakai saat melewati medan berat.'],
            ['type' => 'item', 'name' => 'Kompor dan Logistik', 'rarity' => 4, 'image' => 'kompor-logistik',
             'description' => 'Makanan hangat memulihkan tenaga.',
             'effect' => 'Pulihkan stamina penuh dan kebal dari satu kartu cuaca dingin.'],

            // ---------------- PLACE ----------------
            ['type' => 'place', 'name' => 'Kemah di Pegunungan', 'rarity' => 4, 'image' => 'kemah-pegunungan',
             'description' => 'Tempat berkemah dengan api unggun hangat. Istirahat di sini untuk memulihkan stamina seluruh tim.'],
            ['type' => 'place', 'name' => 'Pos Pendakian', 'rarity' => 4, 'image' => 'pos-pendakian',
             'description' => 'Pondok kayu di tengah hutan pinus. Aman untuk beristirahat, mengisi logistik, dan bertukar item.'],
            ['type' => 'place', 'name' => 'Jembatan Jurang Kabut', 'rarity' => 3, 'image' => 'jembatan-jurang-kabut',
             'description' => 'Jembatan gantung tua di atas jurang berkabut. Uji keberanian tim saat melintas atau ambil risiko jalur pintas.'],
            ['type' => 'place', 'name' => 'Jalur Pegunungan Berangin', 'rarity' => 2, 'image' => 'jalur-pegunungan-berangin',
             'description' => 'Jalur sempit dengan angin kencang.',
             'effect' => 'Jika pemain mendapatkan angka 3 dan 5 di dadu, pemain akan mundur 4 langkah.'],
            ['type' => 'place', 'name' => 'Air Terjun', 'rarity' => 4, 'image' => 'air-terjun',
             'description' => 'Jalur licin dan berkabut, hati-hati terpeleset. Tapi bisa mengisi air bersih dan memulihkan stamina.'],

            // ---------------- ACTION ----------------
            ['type' => 'action', 'name' => 'Bidik Kompas', 'stamina_cost' => 1, 'image' => 'bidik-kompas',
             'description' => 'Tentukan arah azimuth.', 'effect' => 'Intip 1 jalur cabang.'],
            ['type' => 'action', 'name' => 'Berdiri Satu Kaki', 'stamina_cost' => 1, 'image' => 'berdiri-satu-kaki',
             'description' => 'Berdiri satu kaki selama 30 detik.', 'effect' => 'Maju 1 langkah.'],
            ['type' => 'action', 'name' => 'Tahan Nafas', 'stamina_cost' => 1, 'image' => 'tahan-nafas',
             'description' => 'Tahan nafas selama 30 detik.', 'effect' => 'Maju 1 langkah.'],
            ['type' => 'action', 'name' => 'Push Up', 'stamina_cost' => 1, 'image' => 'push-up',
             'description' => 'Push up 10 kali.', 'effect' => 'Maju 1 langkah.'],
            ['type' => 'action', 'name' => 'Jalan Jongkok', 'stamina_cost' => 1, 'image' => 'jalan-jongkok',
             'description' => 'Jalan jongkok 10 detik.', 'effect' => 'Maju 1 langkah.'],
        ];

        foreach ($cards as $card) {
            $card['image']   = 'images/cards/' . $card['image'] . '.jpg';
            $card['user_id'] = $adminId;

            // firstOrCreate: kartu yang sudah ada (mungkin sudah diedit admin) tidak ditimpa
            Card::firstOrCreate(
                ['type' => $card['type'], 'name' => $card['name']],
                $card
            );
        }
    }
}
