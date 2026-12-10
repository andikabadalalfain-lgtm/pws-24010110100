# Tugas 1 & 2 – Pemrograman Web Service

REST API Wilayah: City dan District (Laravel 13, database `webservice-laravel`).

## Identitas

| | |
|---|---|
| Nama | (Andika Badal Alfain) |
| NIM | (24010110100) |

## Perhitungan Nomor Provinsi

Rumus: `nomor provinsi = (dua digit terakhir NIM mod 38) + 1`

- Dua digit terakhir NIM: 00
- 00 mod 38 = 0
- Nomor provinsi = 0 + 1 = **1**

Nomor 1 adalah **Aceh**. Kode wilayah Kemendagri: `11`, kode singkatan di seeder: `ACEH`.

## Menjalankan Project

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Pastikan MySQL di XAMPP sudah menyala dan database `webservice-laravel` sudah dibuat. Semua URL diawali `/api` dan dikirim dengan header `Accept: application/json`.

## Data Seeder (Aceh)

- 4 kota: Kota Banda Aceh (`11.71`), Kota Sabang (`11.72`), Kota Langsa (`11.73`), Kota Lhokseumawe (`11.74`)
- 9 kecamatan, minimal 2 untuk setiap kota (contoh kode: `11.71.01`)

## Endpoint City

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | `/api/cities` | Daftar kota, paginasi 10 per halaman, urut `code` | 200 |
| GET | `/api/provinces/{province}/cities` | Daftar kota di satu provinsi | 200 / 404 |
| GET | `/api/cities/{city}` | Detail kota beserta `province` | 200 / 404 |
| POST | `/api/cities` | Tambah kota | 201 / 422 |
| PUT / PATCH | `/api/cities/{city}` | Ubah kota (PUT wajib lengkap, PATCH boleh sebagian) | 200 / 422 |
| DELETE | `/api/cities/{city}` | Hapus kota (soft delete) | 204 / 409 |

Field: `province_id`, `code`, `name`.

`DELETE /api/cities/{city}` mengembalikan 409 `City still has districts.` jika kota masih punya kecamatan.

## Endpoint District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | `/api/districts` | Daftar kecamatan, paginasi 10 per halaman, urut `code` | 200 |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan di satu kota | 200 / 404 |
| GET | `/api/districts/{district}` | Detail kecamatan beserta `city` | 200 / 404 |
| POST | `/api/districts` | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | `/api/districts/{district}` | Ubah kecamatan (PUT wajib lengkap, PATCH boleh sebagian) | 200 / 422 |
| DELETE | `/api/districts/{district}` | Hapus kecamatan (soft delete) | 204 |

Field: `city_id`, `code`, `name`.

## Aturan Penghapusan

- `DELETE /api/provinces/{province}` mengembalikan 409 `Province still has cities.` jika provinsi masih punya kota.
- `DELETE /api/cities/{city}` mengembalikan 409 `City still has districts.` jika kota masih punya kecamatan.

## Validasi (422)

| Field | Aturan |
|---|---|
| `province_id` / `city_id` | wajib, integer, harus ada di tabel induk dan belum dihapus |
| `code` | wajib, string, maks 10, unique (kode milik sendiri boleh dikirim ulang saat mengubah) |
| `name` | wajib, string, maks 100 |

## Respons 404

- ID yang tidak ada: `Data not found.`
- URL yang tidak ada: `Endpoint not found.`
