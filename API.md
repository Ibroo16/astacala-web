# REST API — Jejak di Atas Langit

Base URL server kelompok: `http://kelompok25.202.10.47.91.sslip.io/api`
Base URL lokal: `http://127.0.0.1:8000/api`

Kirim header ini di **setiap** request:

```
Accept: application/json
```

Endpoint bertanda 🔒 butuh token dari login/register:

```
Authorization: Bearer <token>
```

Endpoint bertanda 👑 hanya untuk **admin**.

---

## Format respons (seragam)

Berhasil:
```json
{ "success": true, "message": "Daftar misi.", "data": [ ... ], "meta": { "current_page": 1, "last_page": 1, "per_page": 15, "total": 9 } }
```
`meta` hanya ada di daftar yang berhalaman.

Gagal:
```json
{ "success": false, "message": "Data yang dikirim tidak valid.", "errors": { "title": ["Judul misi wajib diisi."] } }
```
`errors` hanya ada di error validasi (422).

## Kode status

| Kode | Arti                                                         |
|------|--------------------------------------------------------------|
| 200  | Berhasil                                                     |
| 201  | Data baru berhasil dibuat                                    |
| 401  | Belum login / token salah                                    |
| 403  | Tidak punya akses (bukan admin, atau bukan sesi miliknya)    |
| 404  | Data tidak ditemukan                                         |
| 422  | Validasi gagal → lihat `errors`                              |
| 429  | Terlalu banyak percobaan login (maks 10 per menit)           |

---

## Ringkasan endpoint

| Method       | Endpoint                         | Keterangan                                   | Akses |
|--------------|----------------------------------|----------------------------------------------|-------|
| GET          | `/` (yaitu `/api`)               | Info API + daftar semua endpoint             | publik |
| POST         | `/register`                      | Daftar akun pemain, dapat token              | publik |
| POST         | `/login`                         | Login, dapat token                           | publik |
| GET          | `/me`                            | Data akun yang login                         | 🔒 |
| POST         | `/logout`                        | Hapus token yang dipakai                     | 🔒 |
| GET          | `/dashboard`                     | Ringkasan + data grafik (`?days=14`)         | 🔒 |
| GET          | `/profile`                       | Profil, statistik & badge pemain yang login  | 🔒 |
| GET          | `/users/{id}/profile`            | Profil pemain lain                           | 👑 |
| GET          | `/options`                       | Daftar pilihan (kategori, jenis AR, peran…)  | publik |
| GET          | `/missions`                      | Daftar misi                                  | publik |
| GET          | `/missions/{id}`                 | Detail misi                                  | publik |
| POST         | `/missions`                      | Tambah misi                                  | 👑 |
| PUT / PATCH  | `/missions/{id}`                 | Ubah misi                                    | 👑 |
| DELETE       | `/missions/{id}`                 | Hapus misi                                   | 👑 |
| GET          | `/cards`                         | Daftar kartu                                 | publik |
| GET          | `/cards/{id}`                    | Detail kartu                                 | publik |
| GET          | `/card-types`                    | Jenis kartu + jumlahnya                      | publik |
| POST         | `/cards`                         | Tambah kartu (bisa upload gambar)            | 👑 |
| PUT / PATCH  | `/cards/{id}`                    | Ubah kartu                                   | 👑 |
| DELETE       | `/cards/{id}`                    | Hapus kartu                                  | 👑 |
| GET          | `/sessions`                      | Riwayat sesi (admin: semua, pemain: miliknya)| 🔒 |
| POST         | `/sessions`                      | Mulai sesi baru (dari mobile)                | 🔒 |
| GET          | `/sessions/{id}`                 | Detail sesi + hasil misi                     | 🔒 pemilik/admin |
| PUT / PATCH  | `/sessions/{id}`                 | Perbarui status sesi (dari mobile)           | 🔒 pemilik/admin |
| DELETE       | `/sessions/{id}`                 | Hapus sesi                                   | 👑 |
| POST         | `/sessions/{id}/results`         | Simpan hasil satu misi                       | 🔒 pemilik/admin |
| DELETE       | `/results/{id}`                  | Hapus hasil misi                             | 👑 |

**PUT vs PATCH:** `PUT` = semua field wajib dikirim, `PATCH` = kirim field yang berubah saja.
(Khusus sesi, semua field boleh sebagian baik PUT maupun PATCH.)

---

## Auth

### POST `/register`
```json
{ "name": "Evan", "email": "evan@example.com", "password": "rahasia123", "password_confirmation": "rahasia123", "device_name": "android" }
```
Respons `201`:
```json
{
  "success": true,
  "message": "Akun berhasil dibuat.",
  "data": {
    "user": { "id": 3, "name": "Evan", "email": "evan@example.com", "is_admin": false, "role": "pemain", "created_at": "..." },
    "token": "3|xZy...",
    "token_type": "Bearer"
  }
}
```
Akun dari register selalu **pemain**. Admin dibuat lewat `php artisan user:admin email`.

### POST `/login`
```json
{ "email": "pemain@astacala.test", "password": "password", "device_name": "android" }
```
Respons `200` sama seperti register. Salah email/password → `422`.

### GET `/me` 🔒 · POST `/logout` 🔒

---

## Dashboard

### GET `/dashboard` 🔒
```json
{
  "success": true,
  "message": "Ringkasan dashboard.",
  "data": {
    "totals": { "missions": 9, "cards": 18, "sessions": 3, "users": 2 },
    "cards_by_type": { "character": 3, "item": 5, "place": 5, "action": 5 },
    "missions_by_category": { "gunung": 4, "puzzle": 3, "misteri": 2 },
    "sessions_by_status": { "berjalan": 1, "selesai": 1, "gagal": 1 },
    "sessions_by_ending": { "good": 1, "neutral": 0, "bad": 1 },
    "latest_sessions": [ { "...": "..." } ]
  }
}
```
Untuk pemain: `sessions` hanya menghitung sesi miliknya, `users` = `null`.

---

## Pilihan (untuk dropdown)

### GET `/options`
Berisi: `card_types`, `mission_categories`, `ar_types`, `session_statuses`, `endings`, `player_roles`, `result_statuses`, `cards` (id + nama), dan `clue_cards` (Story/Clue Card untuk dropdown misi).
Setiap pilihan berbentuk `{ "value": "dunia_360", "label": "Dunia 360°" }`.

| Pilihan              | Nilai                                                                          |
|----------------------|--------------------------------------------------------------------------------|
| Kategori misi        | `gunung`, `puzzle` (Puzzle STEAM), `misteri`                                   |
| Interaksi AR         | `objek_visual`, `multimedia`, `adegan`, `dunia_360`, `penanda_multi`, `foto_bingkai` |
| Status sesi          | `berjalan`, `selesai`, `gagal`                                                 |
| Ending               | `good`, `neutral`, `bad`                                                       |
| Peran pemain         | `pathfinder`, `quartermaster`, `chronicler`, `raka_pratama`                    |
| Hasil misi           | `berhasil`, `gagal`, `dilewati`                                                |
| Jenis kartu          | `character`, `item`, `place`, `action`, `clue` (Story/Clue Card)               |

---

## Misi

### Field misi

| Field          | Tipe    | Wajib | Keterangan                                 |
|----------------|---------|-------|--------------------------------------------|
| `pos`          | integer | ya    | nomor pos, 0–50                            |
| `title`        | string  | ya    | maks 100 karakter                          |
| `category`     | string  | ya    | lihat tabel pilihan                        |
| `description`  | string  | ya    | cerita / penjelasan misi                   |
| `ar_type`      | string  |       | jenis interaksi AR                         |
| `objective`    | string  |       | cara menyelesaikan                         |
| `reward`       | string  |       | hadiah / akibat                            |
| `stamina_cost` | integer |       | 0–10                                       |
| `gives_clue`   | boolean |       | memberi Story/Clue Card                    |
| `card_id`      | integer |       | id kartu terkait (target AR)               |
| `clue_card_id` | integer |       | id Story/Clue Card yang didapat bila misi berhasil (harus kartu jenis `clue`); otomatis membuat `gives_clue` = `true` |
| `is_active`    | boolean |       | default `true`                             |

### GET `/missions`
Query opsional: `category`, `q` (cari judul/cerita), `active` (`1`/`0`), `per_page` (default 50), `page`.
Diurutkan berdasarkan nomor pos. Aplikasi mobile sebaiknya memakai `?active=1`.

```json
{
  "success": true,
  "message": "Daftar misi.",
  "data": [
    {
      "id": 4, "pos": 4, "title": "Film yang Tertinggal",
      "category": "misteri", "category_label": "Misteri",
      "ar_type": "dunia_360", "ar_type_label": "Dunia 360°",
      "description": "...", "objective": "...", "reward": "Story/Clue Card pertama.",
      "stamina_cost": 1, "gives_clue": true, "is_active": true,
      "card_id": 10, "card": { "id": 10, "name": "Pos Pendakian", "type": "place", "image_url": "http://.../images/cards/pos-pendakian.jpg" },
      "clue_card_id": 19,
      "clue_card": { "id": 19, "name": "Rol Film Tua", "clue_number": 1, "description": "...", "effect": "...", "image_url": "http://.../images/cards/clue-1-rol-film.jpg" },
      "created_at": "...", "updated_at": "..."
    }
  ],
  "meta": { "current_page": 1, "last_page": 1, "per_page": 50, "total": 9 }
}
```

### POST `/missions` 👑 → `201`
```json
{ "pos": 10, "title": "Badai Pasir", "category": "gunung", "ar_type": "dunia_360", "description": "Angin membawa pasir vulkanik.", "stamina_cost": 2, "gives_clue": false }
```

### PATCH `/missions/{id}` 👑
```json
{ "is_active": false }
```

### DELETE `/missions/{id}` 👑
```json
{ "success": true, "message": "Misi berhasil dihapus.", "data": null }
```

---

## Kartu

| Field          | Tipe    | Wajib | Keterangan                                   |
|----------------|---------|-------|----------------------------------------------|
| `type`         | string  | ya    | `character`, `item`, `place`, `action`, `clue` |
| `name`         | string  | ya    | maks 100 karakter                            |
| `description`  | string  | ya    | penjelasan / guide                           |
| `rarity`       | integer |       | 1–5 bintang (item & place)                   |
| `ability`      | string  |       | nama special ability (character)             |
| `effect`       | string  |       | efek / isi special ability                   |
| `stamina_cost` | integer |       | 0–10 (action)                                |
| `clue_number`  | integer |       | 1–3, urutan Story/Clue Card (hanya jenis `clue`) |
| `image`        | file    |       | jpg/png/webp, maks 2 MB (kirim form-data)    |
| `remove_image` | boolean |       | `1` untuk menghapus gambar saat update       |

### GET `/cards`
Query opsional: `type`, `q`, `per_page` (default 15), `page`.
Contoh semua Story/Clue Card: `GET /cards?type=clue` (urut `clue_number`).

### POST `/cards` 👑
JSON biasa, atau **form-data** kalau ada gambar.

### PUT / PATCH `/cards/{id}` 👑
> **Update dengan gambar:** PHP tidak membaca form-data pada PUT/PATCH.
> Kirim **POST** ke `/api/cards/{id}` sebagai form-data dan tambahkan field `_method` = `PUT` (atau `PATCH`).

---

## Sesi permainan (dari aplikasi mobile)

### Alur yang disarankan untuk mobile
1. `POST /login` → simpan `data.token`
2. `GET /missions?active=1` → daftar misi per pos
3. `POST /sessions` → mulai sesi, simpan `data.id`
4. Setiap misi selesai: `POST /sessions/{id}/results`
5. Perbarui posisi/stamina/clue: `PATCH /sessions/{id}`
6. Akhir permainan: `PATCH /sessions/{id}` dengan `status` + `ending`

### Field sesi (semua opsional)

| Field             | Tipe    | Keterangan                                       |
|-------------------|---------|--------------------------------------------------|
| `team_name`       | string  | nama regu                                        |
| `players`         | array   | maks 4: `[{ "name": "Rina", "role": "pathfinder" }]` |
| `status`          | string  | `berjalan` (default), `selesai`, `gagal`         |
| `ending`          | string  | `good`, `neutral`, `bad`                         |
| `current_pos`     | integer | 0–50                                             |
| `stamina`         | integer | 0–100 (default 10)                               |
| `clues_collected` | integer | 0–3                                              |
| `started_at`      | tanggal | default: waktu sesi dibuat                       |
| `finished_at`     | tanggal | otomatis terisi saat status jadi selesai/gagal   |
| `notes`           | string  | catatan                                          |

### POST `/sessions` 🔒 → `201`
```json
{
  "team_name": "Regu Elang",
  "players": [
    { "name": "Rina", "role": "pathfinder" },
    { "name": "Bima", "role": "quartermaster" },
    { "name": "Sari", "role": "chronicler" }
  ]
}
```
Respons (`data`): `id`, `code` (otomatis, contoh `SES-7K2Q9A`), `status: "berjalan"`, `stamina: 10`, dst.

### PATCH `/sessions/{id}` 🔒
```json
{ "status": "selesai", "ending": "good", "current_pos": 9, "stamina": 4, "clues_collected": 3 }
```

### POST `/sessions/{id}/results` 🔒 → `201`

| Field            | Tipe    | Wajib | Keterangan                              |
|------------------|---------|-------|-----------------------------------------|
| `mission_id`     | integer |       | id misi                                 |
| `status`         | string  | ya    | `berhasil`, `gagal`, `dilewati`         |
| `score`          | integer |       | 0–1000                                  |
| `stamina_change` | integer |       | −20 sampai 20 (contoh `-2`)             |
| `clue_found`     | boolean |       | dapat Story/Clue Card di misi ini       |
| `notes`          | string  |       |                                         |

```json
{ "mission_id": 4, "status": "berhasil", "score": 90, "stamina_change": -1, "clue_found": true }
```

### GET `/sessions/{id}` 🔒
Detail sesi + `players` + `results`. Setiap hasil berisi `mission: { id, pos, title, clue_card }`;
`clue_card` (`{ id, name, clue_number, image_url }`) adalah Story/Clue Card dari misi itu.
Clue yang sudah terkumpul = hasil dengan `clue_found: true` dan `mission.clue_card` terisi.

### GET `/sessions` 🔒
Query opsional: `status`, `q` (kode atau nama regu), `per_page`, `page`.
Admin melihat semua sesi; pemain hanya melihat sesi miliknya.

---

## Akses dari HP / emulator

- Server kelompok: `http://kelompok25.202.10.47.91.sslip.io/api`
- Lokal di Wi-Fi yang sama: jalankan `php artisan serve --host=0.0.0.0`, lalu pakai IP laptop (`ipconfig getifaddr en0`).
- Emulator Android Studio: `http://10.0.2.2:8000/api`

## Coba cepat dengan curl

```bash
BASE=http://kelompok25.202.10.47.91.sslip.io/api

# login (salin data.token dari respons)
curl -s -X POST $BASE/login -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"pemain@astacala.test","password":"password"}'

# daftar misi aktif
curl -s "$BASE/missions?active=1" -H "Accept: application/json"

# mulai sesi (ganti TOKEN)
curl -s -X POST $BASE/sessions -H "Accept: application/json" -H "Content-Type: application/json" \
  -H "Authorization: Bearer TOKEN" -d '{"team_name":"Regu Uji"}'
```

Koleksi Postman: `postman/Astacala-API.postman_collection.json`
(Import → jalankan **Login (admin)** atau **Login (pemain)**; token, id sesi, dan id misi tersimpan otomatis.)


### Grafik dashboard & profil pemain

`GET /dashboard?days=14` 🔒 juga mengirim:
- `sessions_per_day`: `[{ "date": "2026-12-17", "label": "17 Des", "berjalan": 0, "selesai": 3, "gagal": 1, "total": 4 }, ...]`
- `hardest_missions`: misi paling sering gagal, `[{ "mission_id": 4, "title": "...", "pos": 4, "attempts": 43, "fails": 29, "fail_rate": 67 }]`

Admin melihat semua sesi, pemain hanya sesinya sendiri.

`GET /profile` 🔒 (atau `GET /users/{id}/profile` 👑):

```json
{
  "success": true,
  "message": "Profil pemain.",
  "data": {
    "user": { "id": 2, "name": "Pemain Demo", "email": "pemain@astacala.test", "is_admin": false, "role_label": "Pemain", "joined_at": "..." },
    "stats": { "sessions_total": 9, "sessions_finished": 6, "sessions_failed": 2, "good_endings": 2, "summits": 4,
               "clues_total": 12, "best_clues": 3, "missions_success": 36, "missions_failed": 18, "success_rate": 67,
               "best_stamina": 8, "fastest_minutes": 25, "play_minutes": 302 },
    "badges": [{ "key": "penakluk-puncak", "name": "Penakluk Puncak", "description": "...", "icon": "peak",
                 "progress": 1, "target": 1, "earned": true }],
    "rank": { "title": "Penjaga Puncak", "earned": 6, "total": 9, "next_title": "Legenda Gunung", "next_at": 9 },
    "recent_sessions": [ ... ]
  }
}
```

Badge: Langkah Pertama, Penakluk Puncak, Pengungkap Misteri, Pengumpul Clue, Ahli Misi, Stamina Baja, Pendaki Kilat, Pendaki Setia, Pantang Menyerah.
