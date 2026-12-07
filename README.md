# REST API Sistem Servis Laptop

## 1. Deskripsi

REST API Sistem Servis Laptop merupakan API untuk mengelola data pelanggan, perangkat laptop, dan riwayat servis menggunakan Laravel.

## 2. Teknologi

- Laravel
- PHP
- MySQL
- Eloquent ORM
- RESTful JSON API
- Postman

## 3. Basis Data

Nama basis data: `servis_laptop`

Tabel:

1. `pelanggans`
2. `perangkats`
3. `servis`

## 4. Daftar Endpoint

### Pelanggan

| Metode      | Titik akhir           | Fungsi                      |
| :---------- | :-------------------- | :-------------------------- |
| `GET`       | `/api/pelanggan`      | Menampilkan semua pelanggan |
| `POST`      | `/api/pelanggan`      | Menambah data pelanggan     |
| `GET`       | `/api/pelanggan/{id}` | Detail pelanggan            |
| `PUT/PATCH` | `/api/pelanggan/{id}` | Mengubah data pelanggan     |
| `DELETE`    | `/api/pelanggan/{id}` | Menghapus data pelanggan    |

### Perangkat

| Metode      | Titik akhir           | Fungsi                      |
| :---------- | :-------------------- | :-------------------------- |
| `GET`       | `/api/perangkat`      | Menampilkan semua perangkat |
| `POST`      | `/api/perangkat`      | Menambah data perangkat     |
| `GET`       | `/api/perangkat/{id}` | Detail perangkat            |
| `PUT/PATCH` | `/api/perangkat/{id}` | Mengubah data perangkat     |
| `DELETE`    | `/api/perangkat/{id}` | Menghapus data perangkat    |

### Servis

| Metode      | Titik akhir        | Fungsi                     |
| :---------- | :----------------- | :------------------------- |
| `GET`       | `/api/servis`      | Menampilkan riwayat servis |
| `POST`      | `/api/servis`      | Menambah data servis       |
| `GET`       | `/api/servis/{id}` | Detail servis              |
| `PUT/PATCH` | `/api/servis/{id}` | Mengubah data servis       |
| `DELETE`    | `/api/servis/{id}` | Menghapus data servis      |

## 5. Basis Data Relasi

- Pelanggan memiliki banyak perangkat.
- Perangkat dimiliki oleh satu pelanggan.
- Perangkat memiliki banyak riwayat servis.
- Layanan servis dimiliki oleh satu perangkat.

## 6. Validasi dan Status HTTP

- `200 OK`: Permintaan berhasil.
- `201 Created`: Data berhasil dibuat.
- `204 No Content`: Data berhasil dihapus.
- `422 Unprocessable Content`: Validasi gagal.
- `404 Not Found`: Data tidak ditemukan.

## 7. Penomoran Halaman

Endpoint `GET` menggunakan pagination dengan batas 10 data per halaman.

Contoh: `GET /api/pelanggan?page=1`

## 8. Cara Menjalankan

1. Menjalankan MySQL melalui XAMPP.
2. Buka terminal pada folder proyek.
3. Jalankan `php artisan migrate` lalu `php artisan serve`.
4. Gunakan Postman untuk menguji API titik akhir.
