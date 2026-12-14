# Jejak di Atas Langit — Web Kartu Boardgame (Laravel + MySQL)

Web untuk boardgame **Jejak di Atas Langit** (klien: Astacala, Tim 6CM 48-02).
Fitur:

- **Daftar & Login** (register, login, ingat saya, logout)
- **CRUD Kartu** untuk 4 jenis kartu: Character, Item, Place, Action
  - Create: tambah kartu + upload gambar (jpg/png/webp, maks 2 MB)
  - Read: galeri kartu dengan filter jenis, pencarian, dan halaman (pagination)
  - Update: edit kartu, ganti atau hapus gambar
  - Delete: hapus kartu (dengan konfirmasi)
- **Dashboard**: jumlah kartu per jenis, kartu buatanmu, jumlah pengguna, kartu terbaru
- **REST API** (token Laravel Sanctum) untuk aplikasi mobile — dokumentasi lengkap di [`API.md`](API.md), koleksi Postman di `postman/`
- Data awal 18 kartu (3 Character, 5 Item, 5 Place, 5 Action) beserta gambarnya

Galeri dan detail kartu bisa dilihat tanpa login. Tambah, edit, dan hapus wajib login.

## Kebutuhan

- PHP 8.2 atau lebih baru (XAMPP / Laragon versi terbaru sudah cukup)
- Composer
- MySQL / MariaDB

## Cara Menjalankan

1. Ekstrak folder `astacala-web`, lalu buka terminal di folder itu.
2. Install library Laravel:
   ```bash
   composer install
   ```
3. Salin file konfigurasi dan buat key aplikasi:
   ```bash
   cp .env.example .env        # Windows CMD: copy .env.example .env
   php artisan key:generate
   ```
4. Buat database kosong bernama **`astacala`** di phpMyAdmin.
   (Kalau user/password MySQL berbeda, ubah `DB_USERNAME` dan `DB_PASSWORD` di file `.env`.)
5. Buat tabel dan isi data awal:
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server:
   ```bash
   php artisan serve
   ```
   Buka **http://127.0.0.1:8000**

### Akun percobaan

| Email               | Password   |
|---------------------|------------|
| admin@astacala.test | `password` |

Atau langsung buat akun baru lewat menu **Daftar**.

> Untuk mengulang database dari awal: `php artisan migrate:fresh --seed`

## Struktur File Penting

```
app/
  Http/Controllers/
    Api/AuthController.php   -> API: register, login, me, logout (token)
    Api/CardController.php   -> API: CRUD kartu (JSON)
    Concerns/ManagesCards.php-> validasi & upload gambar (dipakai web + API)
    AuthController.php       -> login, daftar, logout
    CardController.php       -> CRUD kartu (index, create, store, show, edit, update, destroy)
    DashboardController.php  -> halaman dashboard
  Models/
    Card.php                 -> model kartu
    User.php                 -> model user (punya banyak kartu)
database/
  migrations/2026_12_14_000000_create_cards_table.php -> tabel cards
  seeders/CardSeeder.php     -> 18 kartu awal
lang/id/validation.php       -> pesan error validasi Bahasa Indonesia
routes/web.php               -> route halaman web
routes/api.php               -> route REST API (/api/...)
app/Http/Resources/          -> format JSON kartu & user
resources/views/
  layouts/app.blade.php      -> template utama (navbar + footer)
  welcome.blade.php          -> beranda
  auth/login.blade.php, auth/register.blade.php
  dashboard.blade.php
  cards/index, show, create, edit, _form, _tile, _delete
public/
  css/style.css              -> semua tampilan (tema peta kuno)
  fonts/                     -> font Cinzel & Crimson Pro (lokal, jalan walau offline)
  images/                    -> logo, papan, dan gambar kartu bawaan
  uploads/cards/             -> gambar hasil upload user
```

## Tabel `cards`

| Kolom        | Tipe                 | Keterangan                                    |
|--------------|----------------------|-----------------------------------------------|
| id           | bigint               | primary key                                   |
| user_id      | bigint, nullable     | pembuat kartu (relasi ke `users`)             |
| type         | varchar(20)          | `character`, `item`, `place`, `action`        |
| name         | varchar(100)         | nama kartu                                    |
| rarity       | tinyint, nullable    | bintang 1–5 (Item & Place)                    |
| description  | text                 | penjelasan / guide                            |
| ability      | varchar(100), null   | nama special ability (Character)              |
| effect       | text, nullable       | efek kartu / isi special ability              |
| stamina_cost | tinyint, nullable    | biaya stamina (Action)                        |
| image        | varchar, nullable    | path gambar di folder `public`                |
| timestamps   |                      | created_at, updated_at                        |

## Daftar Route

| Method    | URL                 | Nama          | Akses      |
|-----------|---------------------|---------------|------------|
| GET       | /                   | home          | publik     |
| GET/POST  | /login              | login         | tamu       |
| GET/POST  | /daftar             | register      | tamu       |
| POST      | /logout             | logout        | login      |
| GET       | /dashboard          | dashboard     | login      |
| GET       | /cards              | cards.index   | publik     |
| GET       | /cards/{id}         | cards.show    | publik     |
| GET       | /cards/create       | cards.create  | login      |
| POST      | /cards              | cards.store   | login      |
| GET       | /cards/{id}/edit    | cards.edit    | login      |
| PUT       | /cards/{id}         | cards.update  | login      |
| DELETE    | /cards/{id}         | cards.destroy | login      |

## REST API

Ringkas (detail di `API.md`):

| Method | URL               | Token |
|--------|-------------------|-------|
| POST   | /api/register     |       |
| POST   | /api/login        |       |
| GET    | /api/me           | ya    |
| POST   | /api/logout       | ya    |
| GET    | /api/card-types   |       |
| GET    | /api/cards        |       |
| GET    | /api/cards/{id}   |       |
| POST   | /api/cards        | ya    |
| PUT/PATCH | /api/cards/{id} | ya  |
| DELETE | /api/cards/{id}   | ya    |
