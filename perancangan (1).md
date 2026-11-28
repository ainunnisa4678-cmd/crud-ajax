# Perancangan Aplikasi CRUD Terintegrasi RESTful API Laravel

## 1. Judul Projek

**Aplikasi Manajemen Data Barang Berbasis Web Menggunakan Laravel dan
RESTful API**

## 2. Latar Belakang

Aplikasi ini dirancang untuk membantu pengguna mengelola data barang
melalui tampilan frontend yang sederhana. Pengguna dapat menambahkan,
melihat, mengubah, dan menghapus data barang. Seluruh proses pengelolaan
data dilakukan melalui RESTful API yang dibuat menggunakan framework
Laravel.

## 3. Tujuan

1.  Membuat aplikasi CRUD (Create, Read, Update, Delete).
2.  Menghubungkan frontend dengan backend melalui RESTful API.
3.  Menerapkan metode HTTP GET, POST, PUT/PATCH, dan DELETE.
4.  Menyimpan data barang ke dalam database MySQL.
5.  Memahami alur komunikasi antara frontend, API, controller, model,
    dan database.

## 4. Teknologi yang Digunakan

-   **Backend:** Laravel (minimal Laravel 11).
-   **Frontend:** Blade dan Bootstrap 5.
-   **API:** Laravel RESTful API dengan format JSON.
-   **Database:** MySQL atau MariaDB.
-   **Pengujian API:** Postman.
-   **Lingkungan pengembangan:** Laragon atau XAMPP.

## 5. Gambaran Umum Aplikasi

Aplikasi memiliki halaman utama yang menampilkan daftar barang dalam
bentuk tabel. Pengguna dapat menambahkan barang melalui formulir,
mengedit data yang sudah tersimpan, dan menghapus barang. Frontend
mengirim permintaan HTTP ke endpoint API Laravel. Backend memproses
permintaan tersebut dan berkomunikasi dengan database, kemudian
mengirimkan respons dalam format JSON.

## 6. Fitur Aplikasi

### A. Read (Menampilkan Data)

Menampilkan seluruh data barang yang tersimpan di database dalam bentuk
tabel.

### B. Create (Menambahkan Data)

Menyediakan formulir untuk memasukkan nama barang, kategori, harga, dan
stok. Data dikirim ke backend menggunakan metode POST.

### C. Update (Mengubah Data)

Memungkinkan pengguna mengubah informasi barang yang sudah ada. Frontend
mengirim data perubahan menggunakan metode PUT atau PATCH.

### D. Delete (Menghapus Data)

Memungkinkan pengguna menghapus data barang berdasarkan ID menggunakan
metode DELETE. Sebelum menghapus, aplikasi menampilkan konfirmasi.

## 7. Rancangan Database

Nama database: `db_crud_api`

Nama tabel: `barangs`

  Kolom         Tipe Data             Keterangan
  ------------- --------------------- ---------------------------
  id            BIGINT, primary key   ID barang, auto increment
  nama_barang   VARCHAR(255)          Nama barang
  kategori      VARCHAR(100)          Kategori barang
  harga         DECIMAL(12,2)         Harga barang
  stok          INTEGER               Jumlah stok
  created_at    TIMESTAMP             Waktu data dibuat
  updated_at    TIMESTAMP             Waktu data diperbarui

Relasi: Pada versi sederhana ini, tabel `barangs` tidak memiliki relasi
dengan tabel lain.

## 8. Rancangan RESTful API

Base URL lokal: `http://127.0.0.1:8000/api`

  Metode HTTP   Endpoint          Fungsi
  ------------- ----------------- -------------------------------
  GET           `/barangs`        Mengambil seluruh data barang
  GET           `/barangs/{id}`   Mengambil detail satu barang
  POST          `/barangs`        Menambahkan barang baru
  PUT/PATCH     `/barangs/{id}`   Memperbarui data barang
  DELETE        `/barangs/{id}`   Menghapus data barang

### Contoh JSON untuk menambahkan atau memperbarui barang

``` json
{
  "nama_barang": "Keyboard",
  "kategori": "Aksesoris Komputer",
  "harga": 150000,
  "stok": 10
}
```

### Contoh respons JSON berhasil

``` json
{
  "message": "Data barang berhasil ditambahkan",
  "data": {
    "id": 1,
    "nama_barang": "Keyboard",
    "kategori": "Aksesoris Komputer",
    "harga": "150000.00",
    "stok": 10
  }
}
```

## 9. Rancangan Tampilan Frontend

### A. Halaman Daftar Barang

Komponen: - Judul halaman "Manajemen Data Barang". - Tombol "Tambah
Barang". - Tabel berisi ID, nama barang, kategori, harga, stok, dan
aksi. - Tombol "Edit" dan "Hapus" pada setiap baris.

### B. Form Tambah Barang

Komponen: - Input nama barang. - Input kategori. - Input harga. - Input
stok. - Tombol "Simpan" dan "Batal".

### C. Form Edit Barang

Form memiliki komponen yang sama dengan form tambah, tetapi isinya
diambil dari data barang yang dipilih. Pengguna dapat memperbarui
informasi lalu menyimpan perubahan.

### D. Konfirmasi Hapus

Sebelum data dihapus, aplikasi menampilkan pesan konfirmasi agar
pengguna tidak menghapus data secara tidak sengaja.

## 10. Alur Kerja Aplikasi

1.  Pengguna membuka halaman daftar barang.
2.  Frontend meminta data ke endpoint `GET /api/barangs`.
3.  Laravel menerima permintaan melalui route API.
4.  Controller mengambil data menggunakan Model.
5.  Model berkomunikasi dengan database MySQL.
6.  Laravel mengirimkan respons JSON ke frontend.
7.  Frontend menampilkan data dalam tabel.
8.  Saat pengguna menambah, mengubah, atau menghapus data, frontend
    mengirim permintaan POST, PUT/PATCH, atau DELETE ke endpoint yang
    sesuai.
9.  Backend memvalidasi dan memproses permintaan, lalu mengirimkan
    respons kepada frontend.
10. Frontend memperbarui tampilan berdasarkan hasil permintaan.

## 11. Rancangan Struktur Folder

Struktur penting pada bagian backend Laravel:

``` text
app/
└── Models/
    └── Barang.php

app/
└── Http/
    └── Controllers/
        └── Api/
            └── BarangController.php

database/
└── migrations/
    └── xxxx_xx_xx_create_barangs_table.php

routes/
└── api.php

resources/
└── views/
    └── barangs/
        └── index.blade.php
```

Keterangan: - `Barang.php`: Model untuk berinteraksi dengan tabel
`barangs`. - `BarangController.php`: Mengatur proses CRUD dan respons
API. - File migration: Membuat struktur tabel database. -
`routes/api.php`: Mendefinisikan endpoint RESTful API. -
`index.blade.php`: Menampilkan antarmuka CRUD kepada pengguna.

## 12. Validasi Data

Backend melakukan validasi sebelum menyimpan atau memperbarui data: -
`nama_barang`: wajib diisi dan berupa teks. - `kategori`: wajib diisi
dan berupa teks. - `harga`: wajib diisi, berupa angka, dan minimal 0. -
`stok`: wajib diisi, berupa bilangan bulat, dan minimal 0.

Jika validasi gagal, API mengirim respons error (umumnya HTTP 422)
beserta informasi kesalahan pada setiap kolom.

## 13. Rencana Pengujian

Pengujian dilakukan menggunakan Postman dan browser.

  ------------------------------------------------------------------------
  No.               Fitur             Metode             Hasil yang
                                                         Diharapkan
  ----------------- ----------------- ------------------ -----------------
  1                 Menampilkan semua GET `/api/barangs` Data barang
                    barang                               tampil dalam JSON

  2                 Melihat detail    GET                Detail barang
                    barang            `/api/barangs/1`   dengan ID 1
                                                         tampil

  3                 Menambahkan       POST               Data tersimpan
                    barang            `/api/barangs`     dan respons
                                                         berhasil

  4                 Mengubah barang   PUT                Data barang
                                      `/api/barangs/1`   berhasil
                                                         diperbarui

  5                 Menghapus barang  DELETE             Data barang
                                      `/api/barangs/1`   berhasil dihapus

  6                 Menguji validasi  POST/PUT dengan    API mengirim
                                      data tidak valid   pesan kesalahan
                                                         validasi
  ------------------------------------------------------------------------

Status HTTP yang diharapkan: - `200 OK`: permintaan berhasil. -
`201 Created`: data berhasil dibuat. - `404 Not Found`: data yang dicari
tidak ditemukan. - `422 Unprocessable Content`: validasi gagal. -
`500 Internal Server Error`: terjadi kesalahan pada server.

## 14. Tahapan Pengerjaan

1.  Membuat project Laravel.
2.  Membuat database MySQL `db_crud_api` dan mengatur koneksi pada file
    `.env`.
3.  Membuat Model `Barang` beserta migration.
4.  Menjalankan migration untuk membuat tabel `barangs`.
5.  Membuat `BarangController` pada folder `Api`.
6.  Mendefinisikan endpoint CRUD pada `routes/api.php`.
7.  Menguji setiap endpoint menggunakan Postman.
8.  Membuat tampilan frontend menggunakan Blade dan Bootstrap.
9.  Menghubungkan frontend dengan API menggunakan JavaScript `fetch`
    atau mekanisme HTTP yang sesuai.
10. Menguji seluruh fungsi CRUD dari tampilan frontend.
11. Mengambil screenshot halaman aplikasi, kode program penting, dan
    hasil pengujian Postman untuk dokumentasi.

**Catatan Laravel 11:** Jika file `routes/api.php` belum tersedia,
jalankan `php artisan install:api` untuk memasang dukungan routing API.
Setelah itu, definisikan endpoint API pada file tersebut.

## 15. Kesimpulan

Aplikasi Manajemen Data Barang dirancang sebagai contoh penerapan CRUD
pada frontend yang terintegrasi dengan RESTful API backend menggunakan
Laravel. Melalui aplikasi ini, pengguna dapat mengelola data barang
dengan mudah, sedangkan proses pengolahan data dilakukan oleh backend
dan disimpan ke database MySQL. Proyek ini juga menjadi sarana untuk
memahami penggunaan metode HTTP GET, POST, PUT/PATCH, dan DELETE dalam
pengembangan aplikasi web.
