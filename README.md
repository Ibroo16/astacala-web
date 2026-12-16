<div align="center">

<img src="public/images/logo-jejak.png" alt="Jejak di Atas Langit" width="300">

# Jejak di Atas Langit

**Web + REST API untuk boardgame AR petualangan pendakian**<br>
Klien: **Astacala** · Tim **6CM 48-02** · Pemrograman Web Interaktif 2 · Telkom University

[![Tests](https://github.com/Ibroo16/astacala-web/actions/workflows/tests.yml/badge.svg)](https://github.com/Ibroo16/astacala-web/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-8.2%20%7C%208.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![OpenAPI](https://img.shields.io/badge/OpenAPI-3.0-6BA539?logo=openapiinitiative&logoColor=white)
![Unity](https://img.shields.io/badge/Unity-Vuforia%20AR-000000?logo=unity&logoColor=white)

[**Demo**](http://kelompok25.202.10.47.91.sslip.io) ·
[**Dokumentasi API (Swagger)**](http://kelompok25.202.10.47.91.sslip.io/api/docs) ·
[**Cara Bermain**](http://kelompok25.202.10.47.91.sslip.io/cara-bermain)

<img src="docs/screenshots/beranda.jpg" alt="Halaman beranda" width="860">

</div>

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur](#fitur)
- [Arsitektur](#arsitektur)
- [Tangkapan Layar](#tangkapan-layar)
- [Teknologi](#teknologi)
- [Menjalankan di Laptop](#menjalankan-di-laptop)
- [REST API](#rest-api)
- [Tes Otomatis & CI](#tes-otomatis--ci)
- [Deploy ke Server](#deploy-ke-server)
- [Struktur Proyek](#struktur-proyek)
- [Tim](#tim)

## Tentang Proyek

**Jejak di Atas Langit** adalah boardgame kooperatif tentang satu regu pendaki yang naik dari perkemahan ke kawah
Puncak Abadi sambil mengungkap misteri pendaki yang hilang. Kartu fisik dipindai dengan **aplikasi AR (Unity + Vuforia)**,
dan setiap hasil misi dikirim ke **REST API** di proyek ini. Web menampilkan galeri kartu, peta jalur, statistik,
serta panel admin untuk mengelola semua data. Satu database dipakai bersama oleh web dan aplikasi mobile, jadi datanya selalu sinkron.

## Fitur

**Untuk pemain**
- 🃏 **Galeri kartu** (Character, Item, Place, Action, Special, Clue) dengan efek miring 3D dan kilau foil untuk kartu langka
- 🗺️ **Peta jalur interaktif**: klik setiap Pos di papan untuk melihat misinya
- 📖 **Cara Bermain** plus unduhan **buku panduan PDF** dan **APK Android**
- 🏅 **Profil pemain**: statistik pribadi, 9 badge pencapaian, dan gelar (Pendaki Pemula sampai Legenda Gunung)
- 🧭 **Jejak perjalanan**: rute regu digambar di atas papan pada detail setiap sesi

**Untuk admin**
- 📊 **Dashboard** dengan grafik SVG: sesi per hari, sebaran ending, misi paling sering gagal
- ✏️ **CRUD misi & kartu** (termasuk upload gambar). Semua operasi berjalan **lewat REST API** dari JavaScript
- 🎮 **Riwayat sesi** dari aplikasi mobile: ubah status, ending, pos, stamina, dan hapus hasil
- 🔴 **Pantau langsung (LIVE)**: hasil misi dari HP muncul sendiri di web tanpa refresh (polling + ETag/304)
- 🧾 **Log aktivitas**: siapa menambah/mengubah/menghapus data apa, kapan, dari IP mana, lengkap dengan perubahan sebelum → sesudah

**Pengalaman pengguna**
- ⌘ **Command palette** (`Ctrl+K` / `⌘K` / `/`): cari kartu, misi, halaman, dan aksi dari mana saja
- 💀 **Skeleton loading** saat data dimuat, dan **halaman error bertema** (404, 403, 419, 429, 500, 503)
- ✨ **Animasi**: awan bergerak, elemen muncul saat scroll, angka menghitung naik, transisi antarhalaman, dan layar loading saat koneksi lambat (otomatis mati jika pengguna memilih *kurangi gerakan*)
- 📱 **Responsif** di HP, ikon aplikasi (*Add to Home Screen*), dan pratinjau link untuk WhatsApp/media sosial

**Teknis**
- 🔐 Autentikasi token **Laravel Sanctum**, peran **admin** dan **pemain**, rate limit login
- 📦 Respons JSON **seragam** `{ success, message, data, meta }` untuk semua endpoint, termasuk error
- 📚 **Dokumentasi OpenAPI 3 + Swagger UI** di `/api/docs`, endpoint bisa langsung dicoba dari browser
- 🔢 **Versi API** `/api/v1/...` (alamat `/api/...` tetap didukung) dan **health check** `GET /api/health`
- 🛡️ **Security headers**: Content-Security-Policy, X-Frame-Options, Referrer-Policy, Permissions-Policy, nosniff
- ✅ **36 tes otomatis** dan **GitHub Actions** di setiap push

## Arsitektur

```mermaid
flowchart LR
    subgraph Mobile["📱 Aplikasi AR (Unity + Vuforia)"]
        U1[Scan kartu & papan]
        U2[JejakApi.cs<br/>GameSessionManager.cs]
    end

    subgraph Web["🌐 Browser"]
        W1[Halaman publik<br/>Blade]
        W2[Panel admin<br/>panel.js]
        W3[Swagger UI<br/>/api/docs]
    end

    subgraph Server["🖥️ Laravel 12"]
        R[REST API /api<br/>Sanctum Bearer token]
        C[Controllers + Resources<br/>validasi & JSON seragam]
        M[(MySQL)]
    end

    U1 --> U2 -- "JSON + Bearer token" --> R
    W2 -- "fetch() + Bearer token" --> R
    W3 -- "Try it out" --> R
    W1 --> C
    R --> C --> M
```

Panel admin sengaja **tidak** memakai controller web biasa. Halaman panel hanya kerangka, lalu `public/js/panel.js`
membaca dan mengubah data lewat REST API yang **sama persis** dengan yang dipakai aplikasi mobile.

## Tangkapan Layar

| Dashboard & grafik | Profil & badge |
|---|---|
| <img src="docs/screenshots/dashboard-grafik.jpg" alt="Dashboard admin dengan grafik"> | <img src="docs/screenshots/profil-badge.jpg" alt="Profil pemain dengan badge"> |
| **Peta jalur interaktif** | **Command palette (Ctrl+K)** |
| <img src="docs/screenshots/peta-jalur.jpg" alt="Peta jalur interaktif"> | <img src="docs/screenshots/command-palette.jpg" alt="Command palette"> |
| **Dokumentasi API (Swagger)** | **Galeri kartu** |
| <img src="docs/screenshots/swagger-api.jpg" alt="Swagger UI"> | <img src="docs/screenshots/galeri-kartu.jpg" alt="Galeri kartu"> |
| **Cara bermain & unduhan** | **Jejak perjalanan regu** |
| <img src="docs/screenshots/cara-bermain.jpg" alt="Halaman cara bermain"> | <img src="docs/screenshots/jejak-sesi.jpg" alt="Jejak perjalanan regu di peta"> |

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12, Laravel Sanctum |
| Database | MySQL / MariaDB (produksi), SQLite in-memory (tes) |
| Frontend | Blade, CSS tanpa framework, JavaScript vanilla (tanpa jQuery/React), grafik SVG buatan sendiri |
| Dokumentasi API | OpenAPI 3.0 + Swagger UI (disimpan lokal di `public/vendor/swagger-ui`) |
| Mobile | Unity, Vuforia Engine, `UnityWebRequest` |
| Kualitas | PHPUnit (36 tes), GitHub Actions, validasi spesifikasi OpenAPI |

## Menjalankan di Laptop

**Kebutuhan:** PHP 8.2+, Composer, MySQL/MariaDB.

```bash
git clone https://github.com/Ibroo16/astacala-web.git
cd astacala-web
composer install
cp .env.example .env            # Windows CMD: copy .env.example .env
php artisan key:generate
# buat database kosong "astacala", lalu sesuaikan DB_* di .env
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000. Tekan **Ctrl+K** untuk mencari apa saja.

| Email | Password | Peran |
|---|---|---|
| `admin@astacala.test` | `password` | Admin |
| `pemain@astacala.test` | `password` | Pemain |

> ⚠️ Di server, **ganti password admin** setelah deploy. Akun yang mendaftar sendiri selalu menjadi pemain;
> jadikan admin dengan `php artisan user:admin email@anggota.com` (`--remove` untuk mencabut).

## REST API

Dokumentasi interaktif: **`/api/docs`** (Swagger UI) · spesifikasi: [`public/docs/openapi.yaml`](public/docs/openapi.yaml) ·
penjelasan tambahan: [`API.md`](API.md) · koleksi Postman: [`postman/`](postman)

```http
POST /api/login
Content-Type: application/json

{ "email": "pemain@astacala.test", "password": "password", "device_name": "unity-android" }
```

```json
{
  "success": true,
  "message": "Login berhasil.",
  "data": { "user": { "id": 2, "name": "Pemain Demo", "role": "pemain" }, "token": "12|q8XG3...", "token_type": "Bearer" }
}
```

| Kelompok | Endpoint utama |
|---|---|
| Auth | `POST /register` · `POST /login` · `GET /me` · `POST /logout` |
| Kartu | `GET /cards` · `GET /cards/{id}` · `POST/PUT/DELETE /cards` 👑 |
| Misi | `GET /missions` · `GET /missions/{id}` · `POST/PUT/DELETE /missions` 👑 |
| Sesi (mobile) | `POST /sessions` · `PATCH /sessions/{id}` · `POST /sessions/{id}/results` |
| Statistik | `GET /dashboard` · `GET /profile` · `GET /users/{id}/profile` 👑 |
| Sistem | `GET /health` · `GET /activity` 👑 |

Semua endpoint juga tersedia di **`/api/v1/...`**. Kode status: `200`, `201`, `304`, `401`, `403`, `404`, `422`, `429`, `503`. 👑 = khusus admin.

## Tes Otomatis & CI

```bash
php artisan test
```

**36 tes / 333 assertion**:
- autentikasi dan hak akses (401/403), validasi (422), serta CRUD dengan upload gambar
- alur sesi dari mobile dan perhitungan badge profil
- data grafik dashboard serta halaman publik, favicon, dan pratinjau link
- **setiap route di `routes/api.php` wajib tercatat di `openapi.yaml`**, sehingga dokumentasi tidak pernah tertinggal dari kode

Setiap `git push` ke `main` dan setiap pull request menjalankan [GitHub Actions](.github/workflows/tests.yml):

- PHPUnit di **PHP 8.2 dan 8.3**
- cek sintaks semua file JavaScript
- validasi spesifikasi OpenAPI

## Deploy ke Server

Server kelompok: http://kelompok25.202.10.47.91.sslip.io

```bash
# di laptop
git push

# di server
update-github
cd ~/api
php artisan migrate --force      # termasuk tabel activity_logs
php artisan db:seed --force      # aman diulang: data yang sudah diedit tidak ditimpa
php artisan optimize:clear
```

**APK Android** terlalu besar untuk GitHub (lebih dari 100 MB). Unggah langsung ke server:

```bash
scp JejakDiAtasLangit.apk kelompok25@202.10.47.91:~/api/public/downloads/JejakDiAtasLangit.apk
```

Sebagai alternatif, isi `JEJAK_APK_URL=` di `.env` dengan link Google Drive.

## Struktur Proyek

```
app/
  Http/Controllers/Api/       REST API: Auth, Card, Mission, GameSession, MissionResult, Dashboard, Profile, Info
  Http/Controllers/           halaman web: Page (peta, cara bermain), Card (galeri), Panel, Auth
  Http/Controllers/Concerns/  ApiResponse (JSON seragam), ManagesCards (validasi + upload)
  Http/Resources/             bentuk JSON setiap model
  Support/PlayerProfile.php   statistik pemain, badge, dan gelar
bootstrap/app.php             format JSON untuk semua error di /api/*
config/jejak.php              link APK & buku panduan
database/                     migrasi + seeder (aman diulang)
public/
  docs/openapi.yaml           spesifikasi OpenAPI 3
  js/panel.js                 panel admin (CRUD lewat API) + grafik SVG
  js/palette.js               command palette Ctrl+K
  js/trailmap.js              peta jalur interaktif
  js/animations.js            animasi scroll, kartu 3D, hitung angka
  downloads/                  buku panduan PDF (+ APK, tidak di Git)
resources/views/              Blade: halaman publik, panel, Swagger, loader
routes/api.php · routes/web.php
tests/Feature/ApiTest.php     36 tes otomatis
.github/workflows/tests.yml   CI GitHub Actions
```

**Tabel database:** `users` (dengan `is_admin`) · `cards` · `missions` · `game_sessions` · `mission_results` · `personal_access_tokens`

## Tim

| Nama | NIM | Peran |
|---|---|---|
| Fairuz Mohammad Yafi | 707082430002 | Desain Boardgame |
| Naufal Naqajiwa Mulian | 707082400038 | Desain Kartu |
| Andika Setia Pambudi | 707082400081 | Desain Kartu |
| Malik Ibrahim | 707082400100 | Pemrograman Web |
| Muhamad Nuriza Ali | 707082400045 | Pemrograman Web |
| Benediktus Evan Saputra | 707082400015 | Aplikasi Mobile |

Dosen pengampu: **Rizky Kharisma, S.Tr.Kom., M.T.** · **Dr. Toufan Diansyah Tambunan, S.T., M.T.**

<div align="center"><sub>Dibuat untuk Astacala · Tim 6CM 48-02 · S1 Terapan Teknologi Rekayasa Multimedia, Telkom University</sub></div>
