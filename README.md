# Warung Madura API — Laravel Monolith

API manajemen produk warung madura berbasis Laravel dengan integrasi
Open Food Facts sebagai public API untuk lookup data produk via barcode.

---

## Prasyarat

- PHP >= 8.2
- Composer
- MySQL / PostgreSQL / SQLite
- Laravel 11

---

## Cara Setup

### 1. Buat proyek Laravel baru

```bash
composer create-project laravel/laravel warung-madura
cd warung-madura
```

### 2. Salin semua file dari repo ini ke proyek Laravel

Struktur file yang perlu disalin:

```
app/
  Http/Controllers/Api/ProdukController.php
  Models/Produk.php
  Services/OpenFoodFactsService.php
database/
  migrations/2024_01_01_000001_create_produks_table.php
  seeders/DatabaseSeeder.php
routes/
  api.php
```

### 3. Konfigurasi database di file .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warung_madura
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan migrasi dan seeder

```bash
php artisan migrate
php artisan db:seed
```

### 5. Jalankan server

```bash
php artisan serve
```

Server berjalan di: http://127.0.0.1:8000

---

## Daftar Endpoint

Base URL: `http://127.0.0.1:8000/api`

| Method   | Endpoint                        | Fungsi                          |
|----------|---------------------------------|---------------------------------|
| GET      | /products                       | Tampilkan semua produk          |
| GET      | /products/{id}                  | Detail produk                   |
| GET      | /products/lookup/{barcode}      | Lookup barcode ke Open Food Facts |
| POST     | /products                       | Tambah produk baru              |
| PUT      | /products/{id}/stok             | Update stok                     |
| PUT      | /products/{id}/brand            | Update brand                    |
| PUT      | /products/{id}/harga            | Update harga                    |
| DELETE   | /products/{id}                  | Hapus produk                    |

---

## Contoh Request & Response

### POST /api/products — Tambah produk dengan barcode

```http
POST /api/products
Content-Type: application/json

{
  "barcode": "8999999100012",
  "stok": 50,
  "harga": 3500
}
```

Sistem otomatis mengisi nama_produk, brand, dan jenis dari Open Food Facts.

Response `201 Created`:
```json
{
  "status": "success",
  "message": "Produk berhasil ditambahkan.",
  "data": {
    "id": 1,
    "barcode": "8999999100012",
    "nama_produk": "Indomie Goreng",
    "brand": "Indomie",
    "jenis": "Mie Instan",
    "stok": 50,
    "harga": 3500,
    "created_at": "2024-01-01T08:00:00.000000Z",
    "updated_at": "2024-01-01T08:00:00.000000Z"
  }
}
```

---

### POST /api/products — Tambah produk tanpa barcode (manual)

```http
POST /api/products
Content-Type: application/json

{
  "nama_produk": "Rokok Gudang Garam 12",
  "brand": "Gudang Garam",
  "jenis": "Rokok",
  "stok": 30,
  "harga": 26000
}
```

---

### GET /api/products/lookup/8999999100012 — Lookup barcode

Response:
```json
{
  "status": "success",
  "barcode": "8999999100012",
  "data": {
    "nama_produk": "Indomie Goreng",
    "brand": "Indomie",
    "jenis": "Mie Instan"
  }
}
```

---

### PUT /api/products/1/stok — Update stok

```http
PUT /api/products/1/stok
Content-Type: application/json

{ "stok": 75 }
```

Response `200 OK`:
```json
{
  "status": "success",
  "message": "Stok berhasil diupdate.",
  "data": { "id": 1, "stok": 75, ... }
}
```

---

### PUT /api/products/1/brand — Update brand

```http
PUT /api/products/1/brand
Content-Type: application/json

{ "brand": "Indomie Special" }
```

---

### PUT /api/products/1/harga — Update harga

```http
PUT /api/products/1/harga
Content-Type: application/json

{ "harga": 4000 }
```

---

### DELETE /api/products/1 — Hapus produk

Response `200 OK`:
```json
{
  "status": "success",
  "message": "Produk \"Indomie Goreng\" berhasil dihapus."
}
```

---

## Kode Status HTTP

| Kode | Arti                             |
|------|----------------------------------|
| 200  | Berhasil                         |
| 201  | Produk berhasil dibuat           |
| 404  | Produk tidak ditemukan           |
| 422  | Validasi gagal                   |
| 500  | Kesalahan server                 |

---

## Integrasi Open Food Facts API

- URL: `https://world.openfoodfacts.org/api/v2/product/{barcode}.json`
- Tidak memerlukan API key
- Gratis dan open source
- Timeout: 5 detik (jika gagal, tetap bisa input manual)

Saat `POST /api/products` dikirim dengan barcode, sistem:
1. Memanggil Open Food Facts API
2. Mengisi `nama_produk`, `brand`, `jenis` secara otomatis
3. Jika tidak ditemukan di API, data diambil dari body request
4. Jika body request pun tidak lengkap, dikembalikan error 422

---

## Testing dengan cURL

```bash
# Semua produk
curl http://127.0.0.1:8000/api/products

# Lookup barcode
curl http://127.0.0.1:8000/api/products/lookup/8999999100012

# Tambah produk
curl -X POST http://127.0.0.1:8000/api/products \
  -H "Content-Type: application/json" \
  -d '{"barcode":"8999999100012","stok":50,"harga":3500}'

# Update stok
curl -X PUT http://127.0.0.1:8000/api/products/1/stok \
  -H "Content-Type: application/json" \
  -d '{"stok":75}'

# Hapus produk
curl -X DELETE http://127.0.0.1:8000/api/products/1
```
