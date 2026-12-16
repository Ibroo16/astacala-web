# Jejak di Atas Langit — Web Admin + REST API (Laravel + MySQL)

Aplikasi web untuk boardgame AR **Jejak di Atas Langit** (klien: Astacala, Tim 6CM 48-02,
Pemrograman Web Interaktif 2). Satu database dipakai bersama oleh **web admin** dan
**aplikasi mobile AR**, sehingga data selalu sinkron.

## Fitur

**Web (Laravel)**
- Halaman publik: Beranda, Galeri Kartu, Tentang
- Login & Daftar. Peran: **Admin** (kelola data) dan **Pemain** (lihat sesinya sendiri)
- **Panel Admin**. Semua data dibaca, ditambah, diubah, dan dihapus **melalui REST API** (`public/js/panel.js`):
  - Dashboard ringkasan: jumlah misi, kartu, dan sesi; grafik hasil sesi & ending
  - Tabel misi + form tambah/ubah + tombol hapus
  - Tabel kartu + form tambah/ubah (upload gambar) + tombol hapus
  - Riwayat sesi dan hasil permainan dari mobile (detail per sesi, ubah status, hapus)

**REST API** (token Laravel Sanctum). Dokumentasi lengkap: [`API.md`](API.md)
- Login & token untuk mobile dan web
- CRUD misi dan CRUD kartu (ubah/hapus khusus admin)
- Sesi permainan dan hasil misi dari mobile
- Validasi input, respons JSON seragam `{ success, message, data }`
- Kode status jelas: 200, 201, 401, 403, 404, 422

**Data awal:** 21 kartu dengan gambar (termasuk 3 Story/Clue Card), 9 misi contoh (pos 1–9), 3 sesi contoh.

**Story/Clue Card:** jenis kartu kelima (`clue`) dengan urutan 1–3. Setiap misi bisa menautkan satu Clue Card
(Panel Admin → Misi → *Story/Clue Card yang didapat*). Detail sesi menampilkan Clue Card yang sudah terkumpul.

## Akun Bawaan

| Email                  | Password   | Peran  |
|------------------------|------------|--------|
| admin@astacala.test    | `password` | Admin  |
| pemain@astacala.test   | `password` | Pemain |

Di server, **ganti password admin** (lihat bagian Server). Akun dari halaman Daftar atau
`POST /api/register` selalu menjadi **pemain**. Untuk menjadikan anggota tim sebagai admin:

```bash
php artisan user:admin email@anggota.com            # jadikan admin
php artisan user:admin email@anggota.com --remove   # kembalikan jadi pemain
```

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- MySQL / MariaDB

## Menjalankan di Laptop

```bash
composer install
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate
# buat database kosong "astacala" di phpMyAdmin / TablePlus
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000, lalu masuk sebagai admin → menu **Panel Admin**.

> Mengulang database dari nol: `php artisan migrate:fresh --seed`

## Server Kelompok (kelompok25)

Web: http://kelompok25.202.10.47.91.sslip.io · API: http://kelompok25.202.10.47.91.sslip.io/api

Setelah `git push` dari laptop, di server:

```bash
update-github
cd <folder proyek di server>
php artisan migrate --force      # tambah tabel baru (aman, data lama tidak hilang)
php artisan db:seed --force      # isi misi & data contoh; aman diulang
php artisan optimize:clear
```

`db:seed` aman dijalankan berulang kali: password admin yang sudah diganti, serta kartu
dan misi yang sudah diedit, **tidak ditimpa**. Sesi contoh hanya diisi kalau tabel sesi masih kosong.

Ganti password admin di server:

```bash
php artisan tinker --execute="App\Models\User::where('email','admin@astacala.test')->update(['password'=>bcrypt('PASSWORD_BARU')]);"
```

## Tes Otomatis

```bash
php artisan test
```

13 tes REST API: login & token, 401/403/404/422, CRUD misi & kartu (termasuk upload gambar),
alur sesi dari mobile, hak akses admin vs pemain, dan keamanan seeder.

## Struktur File Penting

```
app/
  Http/Controllers/
    Api/AuthController.php           -> register, login, me, logout (token)
    Api/DashboardController.php      -> ringkasan jumlah misi, kartu, sesi
    Api/MissionController.php        -> CRUD misi
    Api/CardController.php           -> CRUD kartu
    Api/GameSessionController.php    -> sesi permainan dari mobile
    Api/MissionResultController.php  -> hasil misi per sesi
    Api/OptionsController.php        -> pilihan dropdown (kategori, jenis AR, peran, ...)
    Concerns/ApiResponse.php         -> format JSON seragam { success, message, data }
    Concerns/ManagesCards.php        -> validasi & upload gambar kartu
    PanelController.php              -> halaman panel (kerangka; data lewat API)
    AuthController.php               -> login, daftar, logout (web)
    CardController.php               -> galeri kartu publik
  Http/Middleware/
    EnsureUserIsAdmin.php            -> hanya admin (403)
    EnsureApiToken.php               -> buat token API untuk user yang login di web
  Http/Resources/                    -> bentuk JSON kartu, misi, sesi, hasil, user
  Models/ Card, Mission, GameSession, MissionResult, User
bootstrap/app.php                    -> format JSON untuk semua error di /api/*
database/migrations/                 -> tabel cards, missions, game_sessions, mission_results, is_admin
database/seeders/                    -> data awal (aman diulang)
routes/web.php                       -> halaman web & panel
routes/api.php                       -> REST API
routes/console.php                   -> perintah php artisan user:admin
resources/views/panel/               -> tampilan panel admin
public/js/panel.js                   -> JavaScript panel: semua Read/Create/Update/Delete lewat API
tests/Feature/ApiTest.php            -> tes otomatis REST API
postman/                             -> koleksi Postman
```

## Tabel Database

| Tabel              | Isi                                                                                          |
|--------------------|----------------------------------------------------------------------------------------------|
| `users`            | akun; kolom `is_admin` membedakan admin dan pemain                                           |
| `cards`            | kartu Character / Item / Place / Action / Story-Clue (`clue_number` 1–3 untuk clue)           |
| `missions`         | misi per pos: kategori (gunung / puzzle / misteri), jenis AR, cerita, cara selesai, hadiah, stamina, clue, kartu terkait, Clue Card (`clue_card_id`), aktif |
| `game_sessions`    | sesi dari mobile: kode, regu, pemain + peran, status, ending, pos, stamina, clue, waktu       |
| `mission_results`  | hasil tiap misi dalam sesi: berhasil / gagal / dilewati, skor, perubahan stamina, clue       |

## Halaman Web

| URL                         | Isi                                   | Akses         |
|-----------------------------|---------------------------------------|---------------|
| `/`                         | Beranda                               | publik        |
| `/cards`, `/cards/{id}`     | Galeri & detail kartu                 | publik        |
| `/about`                    | Tentang                               | publik        |
| `/login`, `/daftar`         | Masuk, daftar akun                    | tamu          |
| `/dashboard`                | Ringkasan                             | login         |
| `/panel/sessions`           | Riwayat sesi permainan                | login         |
| `/panel/sessions/{id}`      | Detail sesi + hasil misi              | pemilik/admin |
| `/panel/missions`           | Kelola misi                           | admin         |
| `/panel/cards`              | Kelola kartu                          | admin         |

## Catatan Versi PHP

`composer.lock` 
PHP 8.4, sehingga beberapa paket Symfony terkunci ke
versi yang butuh **PHP 8.4.1+**. Kalau `composer install` di server gagal dengan pesan
"requires php >=8.4.1", jalankan ini **di laptop**, lalu commit dan push `composer.json` + `composer.lock`

```bash
composer config platform.php 8.2.0
composer update
```
