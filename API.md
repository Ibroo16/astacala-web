# REST API — Jejak di Atas Langit

Base URL: `http://127.0.0.1:8000/api`

Kirim header ini di **setiap** request:

```
Accept: application/json
```

Untuk endpoint bertanda 🔒, tambahkan juga token dari login/register:

```
Authorization: Bearer <token>
```

Semua respons berformat JSON.

---

## Ringkasan Endpoint

| Method | Endpoint            | Keterangan                          | Token |
|--------|---------------------|-------------------------------------|-------|
| POST   | `/register`         | Daftar akun, dapat token            |       |
| POST   | `/login`            | Login, dapat token                  |       |
| GET    | `/me`               | Data user yang sedang login         | 🔒    |
| POST   | `/logout`           | Hapus token yang sedang dipakai     | 🔒    |
| GET    | `/card-types`       | Daftar jenis kartu + jumlahnya      |       |
| GET    | `/cards`            | Daftar kartu (filter, cari, halaman)|       |
| GET    | `/cards/{id}`       | Detail kartu                        |       |
| POST   | `/cards`            | Tambah kartu                        | 🔒    |
| PUT    | `/cards/{id}`       | Ubah kartu (semua field)            | 🔒    |
| PATCH  | `/cards/{id}`       | Ubah sebagian field                 | 🔒    |
| DELETE | `/cards/{id}`       | Hapus kartu                         | 🔒    |

---

## Auth

### POST `/register`

Body (JSON):
```json
{
  "name": "Fandi",
  "email": "fandi@example.com",
  "password": "rahasia123",
  "password_confirmation": "rahasia123",
  "device_name": "android"
}
```
Respons `201`:
```json
{
  "message": "Akun berhasil dibuat.",
  "user": { "id": 2, "name": "Fandi", "email": "fandi@example.com", "created_at": "..." },
  "token": "2|xZy...",
  "token_type": "Bearer"
}
```

### POST `/login`

Body:
```json
{ "email": "admin@astacala.test", "password": "password", "device_name": "android" }
```
Respons `200` sama seperti register. Kalau salah, respons `422`:
```json
{ "message": "Email atau password salah.", "errors": { "email": ["Email atau password salah."] } }
```

### GET `/me` 🔒
```json
{ "user": { "id": 1, "name": "Admin Astacala", "email": "admin@astacala.test", "created_at": "..." } }
```

### POST `/logout` 🔒
```json
{ "message": "Logout berhasil." }
```

---

## Kartu

### Field kartu

| Field          | Tipe     | Wajib | Keterangan                                   |
|----------------|----------|-------|----------------------------------------------|
| `type`         | string   | ya    | `character`, `item`, `place`, `action`       |
| `name`         | string   | ya    | maks 100 karakter                            |
| `description`  | string   | ya    | penjelasan / guide                           |
| `rarity`       | integer  |       | 1–5 (bintang, untuk item & place)            |
| `ability`      | string   |       | nama special ability (character)             |
| `effect`       | string   |       | efek / isi special ability                   |
| `stamina_cost` | integer  |       | 0–10 (biaya stamina, untuk action)           |
| `image`        | file     |       | jpg/png/webp, maks 2 MB (kirim multipart)    |
| `remove_image` | boolean  |       | `1` untuk menghapus gambar saat update       |

### GET `/cards`

Query (semua opsional):
- `type` — `character` / `item` / `place` / `action`
- `q` — kata kunci di nama atau penjelasan
- `per_page` — jumlah per halaman (1–100, default 12)
- `page` — nomor halaman

Contoh: `/api/cards?type=item&q=sepatu`

Respons:
```json
{
  "data": [
    {
      "id": 5,
      "type": "item",
      "type_label": "Item Card",
      "name": "Sepatu Gunung Kilat",
      "rarity": 4,
      "description": "Sepatu spesial yang membuat langkah lebih ringan dan cepat.",
      "ability": null,
      "effect": "Maju 2 petak ekstra dalam satu giliran.",
      "stamina_cost": null,
      "image_url": "http://127.0.0.1:8000/images/cards/sepatu-gunung-kilat.jpg",
      "created_by": { "id": 1, "name": "Admin Astacala" },
      "created_at": "2026-12-14T08:00:00+00:00",
      "updated_at": "2026-12-14T08:00:00+00:00"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": null },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 12, "total": 1 }
}
```

### GET `/cards/{id}`
```json
{ "data": { "id": 5, "type": "item", "name": "Sepatu Gunung Kilat", "...": "..." } }
```
Kalau id tidak ada → `404`.

### POST `/cards` 🔒

Tanpa gambar, cukup JSON:
```json
{
  "type": "action",
  "name": "Sit Up",
  "description": "Sit up 10 kali.",
  "effect": "Maju 1 langkah.",
  "stamina_cost": 1
}
```
Dengan gambar, kirim sebagai **form-data** (multipart) dan sertakan field `image`.

Respons `201`:
```json
{ "data": { "id": 19, "name": "Sit Up", "...": "..." }, "message": "Kartu berhasil ditambahkan." }
```

### PUT / PATCH `/cards/{id}` 🔒

- `PUT` — semua field wajib dikirim.
- `PATCH` — kirim field yang mau diubah saja, contoh: `{ "rarity": 5 }`

> **Update dengan gambar:** PHP tidak membaca form-data pada request PUT/PATCH.
> Kirim sebagai **POST** ke `/api/cards/{id}` dengan form-data, lalu tambahkan
> field `_method` = `PUT` (atau `PATCH`).

Respons `200`:
```json
{ "data": { "...": "..." }, "message": "Kartu berhasil diperbarui." }
```

### DELETE `/cards/{id}` 🔒
```json
{ "message": "Kartu berhasil dihapus." }
```

### GET `/card-types`
```json
{
  "data": [
    { "type": "character", "label": "Character Card", "total": 3 },
    { "type": "item", "label": "Item Card", "total": 5 },
    { "type": "place", "label": "Place Card", "total": 5 },
    { "type": "action", "label": "Action Card", "total": 5 }
  ]
}
```

---

## Kode Status

| Kode | Arti                                                    |
|------|---------------------------------------------------------|
| 200  | Berhasil                                                |
| 201  | Data baru berhasil dibuat                               |
| 401  | Belum login / token salah → `{"message":"Unauthenticated."}` |
| 404  | Data tidak ditemukan                                    |
| 422  | Validasi gagal → lihat `errors`                         |
| 429  | Terlalu banyak percobaan login (maks 10 per menit)      |

## Akses dari HP / emulator

`127.0.0.1` hanya berlaku di laptop itu sendiri. Agar API bisa dipanggil dari HP
atau emulator di jaringan Wi-Fi yang sama:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Lalu pakai IP laptop, contoh `http://192.168.1.10:8000/api`
(cek IP di Mac: `ipconfig getifaddr en0`).
Untuk emulator Android bawaan Android Studio, gunakan `http://10.0.2.2:8000/api`.
Ubah juga `APP_URL` di `.env` ke alamat yang sama supaya `image_url` benar.

## Coba cepat dengan curl

```bash
# login, simpan token
curl -s -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"admin@astacala.test","password":"password"}'

# daftar kartu item
curl -s "http://127.0.0.1:8000/api/cards?type=item" -H "Accept: application/json"

# tambah kartu (ganti TOKEN)
curl -s -X POST http://127.0.0.1:8000/api/cards \
  -H "Accept: application/json" -H "Authorization: Bearer TOKEN" \
  -F type=action -F name="Sit Up" -F description="Sit up 10 kali." \
  -F effect="Maju 1 langkah." -F stamina_cost=1
```

Koleksi Postman siap pakai: `postman/Astacala-API.postman_collection.json`
(Import di Postman → setelah request **Login**, token otomatis tersimpan).
