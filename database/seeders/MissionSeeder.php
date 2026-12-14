<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Mission;
use Illuminate\Database\Seeder;

/**
 * Misi contoh untuk setiap pos. Silakan sesuaikan dengan rancangan final tim.
 */
class MissionSeeder extends Seeder
{
    public function run(): void
    {
        $card = fn (string $name) => Card::where('name', $name)->value('id');

        $missions = [
            ['pos' => 1, 'title' => 'Persiapan di Base Camp', 'category' => 'gunung', 'ar_type' => 'objek_visual',
             'description' => 'Tim berkumpul di perkemahan kaki gunung. Periksa perlengkapan sebelum berangkat.',
             'objective' => 'Pindai Item Card untuk melihat perlengkapan dalam AR, lalu pilih 2 item yang dibawa.',
             'reward' => 'Mulai dengan stamina penuh.', 'stamina_cost' => 0, 'gives_clue' => false,
             'card_id' => $card('Kompor dan Logistik')],
            ['pos' => 2, 'title' => 'Bidik Arah Kompas', 'category' => 'puzzle', 'ar_type' => 'penanda_multi',
             'description' => 'Persimpangan jalur pertama. Hanya satu arah yang menuju puncak.',
             'objective' => 'Gabungkan kartu Peta & Kompas dengan kartu tempat untuk menentukan arah azimuth.',
             'reward' => 'Boleh mengintip 1 jalur cabang.', 'stamina_cost' => 1, 'gives_clue' => false,
             'card_id' => $card('Peta & Kompas')],
            ['pos' => 3, 'title' => 'Memuat Jembatan', 'category' => 'puzzle', 'ar_type' => 'adegan',
             'description' => 'Jembatan gantung di atas jurang berkabut harus diperbaiki sebelum dilewati.',
             'objective' => 'Susun papan jembatan di adegan AR dengan beban seimbang.',
             'reward' => 'Jalur pintas terbuka (maju 2 langkah).', 'stamina_cost' => 2, 'gives_clue' => false,
             'card_id' => $card('Jembatan Jurang Kabut')],
            ['pos' => 4, 'title' => 'Film yang Tertinggal', 'category' => 'misteri', 'ar_type' => 'dunia_360',
             'description' => 'Di pos ini tertinggal sebuah rol film milik pendaki yang hilang.',
             'objective' => 'Jelajahi panorama 360° pos pendakian dan temukan rol filmnya.',
             'reward' => 'Story/Clue Card pertama.', 'stamina_cost' => 1, 'gives_clue' => true,
             'card_id' => $card('Pos Pendakian')],
            ['pos' => 5, 'title' => 'Kabut Pekat', 'category' => 'gunung', 'ar_type' => 'adegan',
             'description' => 'Kabut turun mendadak. Jarak pandang hanya beberapa meter.',
             'objective' => 'Selesaikan tantangan Action Card sebelum kabut menutup jalur.',
             'reward' => 'Gagal: stamina berkurang 2 dan risiko hipotermia.', 'stamina_cost' => 2, 'gives_clue' => false,
             'card_id' => $card('Tahan Nafas')],
            ['pos' => 6, 'title' => 'Kode di Batu Tua', 'category' => 'puzzle', 'ar_type' => 'multimedia',
             'description' => 'Sebuah batu bertuliskan simbol aneh di tepi air terjun.',
             'objective' => 'Pindai kode QR pada kartu dan pecahkan teka-teki di dalamnya.',
             'reward' => 'Story/Clue Card kedua.', 'stamina_cost' => 1, 'gives_clue' => true,
             'card_id' => $card('Air Terjun')],
            ['pos' => 7, 'title' => 'Tanah Longsor', 'category' => 'gunung', 'ar_type' => 'objek_visual',
             'description' => 'Jalur tertutup longsoran. Tim harus mencari jalan memutar.',
             'objective' => 'Gunakan Tali Karmantel & Carabiner untuk melewati tebing.',
             'reward' => 'Tanpa tali: mundur 4 langkah.', 'stamina_cost' => 2, 'gives_clue' => false,
             'card_id' => $card('Tali Karmantel & Carabiner')],
            ['pos' => 8, 'title' => 'Pesan Raka Pratama', 'category' => 'misteri', 'ar_type' => 'adegan',
             'description' => 'Raka Pratama muncul membawa kabar tentang pendaki yang hilang.',
             'objective' => 'Dengarkan cerita Raka di adegan AR dan jawab pertanyaannya dengan benar.',
             'reward' => 'Story/Clue Card ketiga.', 'stamina_cost' => 1, 'gives_clue' => true,
             'card_id' => null],
            ['pos' => 9, 'title' => 'Foto di Puncak', 'category' => 'gunung', 'ar_type' => 'foto_bingkai',
             'description' => 'Tim tiba di kawah puncak. Abadikan momen kemenangan.',
             'objective' => 'Ambil foto tim dengan bingkai khusus Jejak di Atas Langit.',
             'reward' => 'Ending ditentukan dari jumlah Clue Card yang terkumpul.', 'stamina_cost' => 0, 'gives_clue' => false,
             'card_id' => null],
        ];

        foreach ($missions as $m) {
            // firstOrCreate: misi yang sudah ada (mungkin sudah diedit admin) tidak ditimpa
            Mission::firstOrCreate(['pos' => $m['pos'], 'title' => $m['title']], $m + ['is_active' => true]);
        }
    }
}
