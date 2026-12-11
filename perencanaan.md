# Perencanaan Implementasi CRUD AJAX dengan RESTful API Laravel

## 1. Judul Projek

**Implementasi CRUD Menggunakan AJAX, RESTful API Laravel, Bootstrap,
dan SweetAlert2**

## 2. Deskripsi Projek

Aplikasi ini merupakan aplikasi pengelolaan data sederhana yang
menerapkan operasi CRUD (Create, Read, Update, Delete) melalui RESTful
API Laravel. Seluruh proses pengambilan, penambahan, pengubahan, dan
penghapusan data dilakukan menggunakan AJAX sehingga halaman tidak perlu
dimuat ulang (*reload*).

Data ditampilkan dalam tabel HTML dengan tampilan Bootstrap. Formulir
digunakan untuk menambah dan mengubah data, sedangkan SweetAlert2
digunakan untuk menampilkan notifikasi keberhasilan, kegagalan, dan
konfirmasi penghapusan.

Dokumen ini menggunakan contoh pengelolaan **data mahasiswa** dengan
Laravel 13, MySQL/MariaDB, Bootstrap, jQuery AJAX, dan SweetAlert2. Nama
tabel, kolom, atau framework frontend dapat disesuaikan dengan kebutuhan
tugas.

## 3. Tujuan

1.  Membuat RESTful API Laravel untuk mengelola data mahasiswa.
2.  Mengambil dan menampilkan data API ke dalam tabel HTML menggunakan
    AJAX.
3.  Menambahkan data melalui formulir dengan metode POST.
4.  Mengubah data menggunakan metode PUT/PATCH.
5.  Menghapus data menggunakan metode DELETE.
6.  Mengintegrasikan seluruh fungsi CRUD dalam satu halaman tanpa
    reload.
7.  Menerapkan validasi dan notifikasi menggunakan SweetAlert2.
8.  Menguji setiap endpoint melalui browser atau Postman.

## 4. Teknologi yang Digunakan

  Teknologi       Kegunaan
  --------------- ---------------------------------------------
  Laravel 13      Backend dan pembuatan RESTful API
  PHP             Bahasa pemrograman backend
  MySQL/MariaDB   Penyimpanan data
  HTML            Struktur halaman
  Bootstrap 5     Tampilan tabel, formulir, tombol, dan modal
  jQuery AJAX     Mengirim dan menerima data tanpa reload
  SweetAlert2     Notifikasi dan konfirmasi
  Postman         Pengujian endpoint API
  Browser         Pengujian tampilan dan fungsi AJAX

## 5. Ruang Lingkup dan Fitur

Aplikasi memiliki satu halaman utama yang memuat: - Tabel daftar
mahasiswa. - Tombol **Tambah Mahasiswa**. - Formulir tambah dan edit
data. - Tombol **Edit** dan **Hapus** pada setiap baris tabel. -
Validasi input sebelum data dikirim. - Notifikasi berhasil atau gagal
menggunakan SweetAlert2. - Pembaruan tabel secara otomatis setelah
operasi CRUD berhasil.

### Struktur data mahasiswa

  Kolom        Tipe data      Keterangan
  ------------ -------------- ---------------------------------------
  id           BIGINT         Primary key, otomatis
  nim          VARCHAR(20)    Nomor induk mahasiswa, wajib dan unik
  nama         VARCHAR(100)   Nama mahasiswa, wajib
  jurusan      VARCHAR(100)   Program studi/jurusan, wajib
  email        VARCHAR(100)   Email mahasiswa, wajib dan unik
  created_at   TIMESTAMP      Waktu data dibuat
  updated_at   TIMESTAMP      Waktu data diperbarui

## 6. Rancangan Database

Nama database yang digunakan: `db_crud_ajax`.

Tabel yang digunakan: `mahasiswa`.

Migration direncanakan memiliki kolom: - `id` sebagai primary key. -
`nim` dengan aturan unique. - `nama`. - `jurusan`. - `email` dengan
aturan unique. - `timestamps`.

Model `Mahasiswa` menggunakan tabel `mahasiswa` dan mengizinkan
pengisian massal pada kolom `nim`, `nama`, `jurusan`, dan `email`
melalui properti `$fillable`.

## 7. Rancangan Endpoint RESTful API

Semua endpoint menggunakan prefix `/api`.

  Metode      Endpoint                Fungsi
  ----------- ----------------------- ----------------------------------
  GET         `/api/mahasiswa`        Mengambil seluruh data mahasiswa
  GET         `/api/mahasiswa/{id}`   Mengambil satu data mahasiswa
  POST        `/api/mahasiswa`        Menambahkan mahasiswa
  PUT/PATCH   `/api/mahasiswa/{id}`   Memperbarui data mahasiswa
  DELETE      `/api/mahasiswa/{id}`   Menghapus data mahasiswa

### Rancangan respons API

Respons berhasil sebaiknya menggunakan format JSON yang konsisten,
misalnya: - GET: mengembalikan daftar atau satu data mahasiswa. - POST:
mengembalikan pesan dan data yang berhasil dibuat. - PUT/PATCH:
mengembalikan pesan dan data terbaru. - DELETE: mengembalikan pesan
bahwa data berhasil dihapus.

Jika validasi gagal, API mengembalikan status HTTP `422` beserta detail
kesalahan. Jika data tidak ditemukan, API mengembalikan status `404`.

## 8. Rancangan Proses CRUD Menggunakan AJAX

### A. Read (GET)

1.  Ketika halaman dibuka, fungsi AJAX dijalankan.
2.  AJAX mengirim request GET ke `/api/mahasiswa`.
3.  Laravel mengambil data dari database dan mengirimkannya dalam format
    JSON.
4.  JavaScript membaca respons JSON.
5.  Data ditampilkan sebagai baris-baris pada tabel Bootstrap.
6.  Jika terjadi kesalahan, tampilkan notifikasi SweetAlert2.

### B. Create (POST)

1.  Pengguna menekan tombol **Tambah Mahasiswa**.
2.  Formulir ditampilkan dalam modal atau bagian form pada halaman.
3.  Pengguna mengisi NIM, nama, jurusan, dan email.
4.  JavaScript memeriksa input wajib dan format email.
5.  AJAX mengirim data menggunakan metode POST ke `/api/mahasiswa`.
6.  Laravel memvalidasi data dan menyimpannya ke database.
7.  Jika berhasil, tampilkan notifikasi SweetAlert2 dan panggil kembali
    fungsi Read agar tabel diperbarui tanpa reload.
8.  Jika gagal, tampilkan pesan validasi atau pesan kesalahan.

### C. Update (PUT/PATCH)

1.  Pengguna menekan tombol **Edit** pada baris data.
2.  Data mahasiswa yang dipilih dimasukkan ke formulir.
3.  Pengguna mengubah data yang diperlukan.
4.  JavaScript memvalidasi input.
5.  AJAX mengirim request PUT atau PATCH ke `/api/mahasiswa/{id}`.
6.  Laravel memvalidasi dan memperbarui data di database.
7.  Jika berhasil, tampilkan notifikasi dan muat ulang isi tabel melalui
    AJAX, bukan reload halaman.

### D. Delete (DELETE)

1.  Pengguna menekan tombol **Hapus**.
2.  SweetAlert2 menampilkan konfirmasi penghapusan.
3.  Jika pengguna menyetujui, AJAX mengirim request DELETE ke
    `/api/mahasiswa/{id}`.
4.  Laravel menghapus data dari database.
5.  Jika berhasil, tampilkan notifikasi dan perbarui tabel melalui
    fungsi Read.
6.  Jika pengguna membatalkan, data tidak dihapus.

## 9. Rancangan Validasi Formulir

Validasi dilakukan di sisi frontend dan backend. Validasi frontend
membantu pengguna mengisi formulir dengan benar, sedangkan validasi
backend tetap wajib untuk menjaga keamanan dan konsistensi data.

  Kolom     Aturan validasi
  --------- ---------------------------------------------
  NIM       Wajib diisi, maksimal 20 karakter, dan unik
  Nama      Wajib diisi, maksimal 100 karakter
  Jurusan   Wajib diisi, maksimal 100 karakter
  Email     Wajib diisi, format email valid, dan unik

Pada proses Update, aturan unik NIM dan email harus mengecualikan data
mahasiswa yang sedang diedit. Pesan kesalahan dari respons API
ditampilkan dekat kolom yang sesuai atau melalui SweetAlert2.

## 10. Rancangan Struktur Folder/File

Struktur utama yang direncanakan:

``` text
project-crud-ajax/
├── app/
│   └── Models/
│       └── Mahasiswa.php
├── database/
│   └── migrations/
│       └── xxxx_xx_xx_create_mahasiswa_table.php
├── routes/
│   ├── api.php
│   └── web.php
├── app/Http/Controllers/
│   └── Api/
│       └── MahasiswaController.php
└── resources/views/
    └── mahasiswa/
        └── index.blade.php
```

Catatan: nama dan lokasi file controller dapat disesuaikan dengan
struktur proyek. Halaman Blade berisi HTML Bootstrap dan
JavaScript/jQuery AJAX. Endpoint API didefinisikan pada
`routes/api.php`, sedangkan route web digunakan untuk membuka halaman
utama.

## 11. Rancangan Antarmuka

Halaman utama dirancang dengan komponen berikut: 1. Navbar atau judul
aplikasi **Data Mahasiswa**. 2. Tombol **Tambah Mahasiswa**. 3. Tabel
Bootstrap dengan kolom No., NIM, Nama, Jurusan, Email, dan Aksi. 4.
Tombol Edit dan Hapus pada kolom Aksi. 5. Modal formulir untuk tambah
dan edit data. 6. SweetAlert2 untuk notifikasi dan konfirmasi.

Tampilan dibuat responsif agar dapat digunakan pada layar desktop maupun
perangkat mobile.

## 12. Rencana Pengujian

Pengujian dilakukan melalui Postman untuk memastikan endpoint API
berjalan, kemudian melalui browser untuk memastikan integrasi AJAX dan
tampilan bekerja tanpa reload halaman.

  -----------------------------------------------------------------------------------
  No.            Fitur          Metode           Data/aksi pengujian  Hasil yang
                                                                      diharapkan
  -------------- -------------- ---------------- -------------------- ---------------
  1              Read           GET              Buka                 API
                                                 `/api/mahasiswa`     mengembalikan
                                                                      daftar
                                                                      mahasiswa dalam
                                                                      JSON

  2              Read satu data GET              Buka                 API
                                                 `/api/mahasiswa/1`   mengembalikan
                                                                      data dengan ID
                                                                      1

  3              Create         POST             Kirim NIM, nama,     Data tersimpan
                                                 jurusan, dan email   dan respons
                                                 yang valid           berhasil

  4              Validasi       POST             Kirim data wajib     API
                 Create                          yang kosong atau     mengembalikan
                                                 email tidak valid    status 422 dan
                                                                      pesan validasi

  5              Update         PUT/PATCH        Ubah data pada       Data berhasil
                                                 `/api/mahasiswa/1`   diperbarui

  6              Delete         DELETE           Hapus                Data berhasil
                                                 `/api/mahasiswa/1`   dihapus

  7              ID tidak       GET/PUT/DELETE   Gunakan ID yang      API
                 ditemukan                       tidak tersedia       mengembalikan
                                                                      status 404

  8              Integrasi AJAX Browser          Tambah, edit, dan    Tabel berubah
                                                 hapus dari halaman   tanpa reload
                                                 utama                halaman

  9              Notifikasi     Browser          Jalankan operasi     SweetAlert2
                                                 berhasil dan gagal   menampilkan
                                                                      pesan yang
                                                                      sesuai
  -----------------------------------------------------------------------------------

### Bukti pengujian yang perlu dilampirkan

-   Screenshot hasil GET pada Postman.
-   Screenshot hasil POST pada Postman.
-   Screenshot hasil PUT/PATCH pada Postman.
-   Screenshot hasil DELETE pada Postman.
-   Screenshot halaman utama yang menampilkan tabel data.
-   Screenshot formulir tambah dan edit.
-   Screenshot notifikasi berhasil dan validasi gagal.
-   Jika memungkinkan, rekam atau dokumentasikan bahwa tabel berubah
    tanpa memuat ulang halaman.

## 13. Tahapan Pengerjaan

1.  Membuat project Laravel 13.
2.  Mengatur koneksi database MySQL/MariaDB pada file `.env`.
3.  Membuat migration tabel mahasiswa.
4.  Membuat model `Mahasiswa`.
5.  Membuat `MahasiswaController` untuk API.
6.  Mendefinisikan endpoint pada `routes/api.php`.
7.  Menguji endpoint GET, POST, PUT/PATCH, dan DELETE melalui Postman.
8.  Membuat halaman utama Blade dengan Bootstrap.
9.  Menambahkan jQuery dan SweetAlert2.
10. Membuat fungsi AJAX untuk Read, Create, Update, dan Delete.
11. Menambahkan validasi frontend dan backend.
12. Menguji seluruh fitur melalui browser.
13. Mengambil screenshot sebagai bukti pengerjaan.

## 14. Kriteria Keberhasilan

Projek dinyatakan berhasil apabila: - Seluruh endpoint RESTful API dapat
digunakan. - Data tersimpan, ditampilkan, diperbarui, dan dihapus dari
database. - Semua operasi CRUD pada halaman utama menggunakan AJAX. -
Tidak terjadi reload halaman ketika operasi CRUD dilakukan. - Validasi
berjalan dan pesan kesalahan dapat dipahami pengguna. - SweetAlert2
menampilkan notifikasi keberhasilan, kegagalan, dan konfirmasi
penghapusan. - Pengujian melalui Postman dan browser berhasil serta
memiliki bukti screenshot.

## 15. Kesimpulan

Melalui projek ini, aplikasi pengelolaan data mahasiswa dirancang dengan
mengintegrasikan RESTful API Laravel dan AJAX. Penggunaan Bootstrap
membuat tampilan lebih terstruktur dan responsif, sedangkan SweetAlert2
membantu memberikan informasi kepada pengguna. Dengan pendekatan AJAX,
seluruh proses CRUD dapat dilakukan dalam satu halaman tanpa reload
sehingga interaksi aplikasi menjadi lebih cepat dan nyaman.

## 16. Ceklis Implementasi dan Evaluasi Perancangan

Berikut adalah daftar periksa (*checklist*) komprehensif untuk memantau kemajuan pengerjaan proyek dari tahap inisialisasi hingga pengujian akhir:

### 1. Inisialisasi & Konfigurasi Lingkungan
- [x] Buat project baru Laravel 13 (`composer create-project laravel/laravel .`)
- [x] Buat database `db_crud_ajax` di MySQL/MariaDB
- [x] Konfigurasi koneksi database pada file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
- [x] Pastikan route API aktif (`php artisan install:api` jika menggunakan Laravel 11/12/13)

### 2. Database & Model
- [x] Buat migration tabel `mahasiswa` (`php artisan make:migration create_mahasiswa_table`)
- [x] Definisikan skema kolom migration:
  - [x] `id` (bigIncrements / id)
  - [x] `nim` (string 20, unique)
  - [x] `nama` (string 100)
  - [x] `jurusan` (string 100)
  - [x] `email` (string 100, unique)
  - [x] `timestamps`
- [x] Jalankan migration (`php artisan migrate`)
- [x] Buat model `Mahasiswa` (`php artisan make:model Mahasiswa`)
- [x] Konfigurasi properti `$fillable` pada model `Mahasiswa` (`nim`, `nama`, `jurusan`, `email`)

### 3. Backend RESTful API
- [x] Buat controller API `MahasiswaController` (`php artisan make:controller Api/MahasiswaController --api`)
- [x] Daftarkan route API di `routes/api.php` (`Route::apiResource('mahasiswa', MahasiswaController::class)`)
- [x] Implementasi method `index()` untuk mengambil seluruh data (GET `/api/mahasiswa`)
- [x] Implementasi method `store()` untuk menambah data & validasi input (POST `/api/mahasiswa`)
- [x] Implementasi method `show()` untuk mengambil data tunggal (GET `/api/mahasiswa/{id}`)
- [x] Implementasi method `update()` untuk mengubah data dengan validasi unik terkecualikan (PUT/PATCH `/api/mahasiswa/{id}`)
- [x] Implementasi method `destroy()` untuk menghapus data (DELETE `/api/mahasiswa/{id}`)
- [x] Standarisasi format respons JSON (HTTP status code, status message, data / error payload)

### 4. Pengujian API via Automated Tests & Postman
- [x] Test GET `/api/mahasiswa` (status 200 OK, respons list JSON)
- [x] Test GET `/api/mahasiswa/{id}` dengan ID valid (status 200 OK)
- [x] Test GET `/api/mahasiswa/{id}` dengan ID tidak ditemukan (status 404 Not Found)
- [x] Test POST `/api/mahasiswa` dengan payload valid (status 201/200, data tersimpan)
- [x] Test POST `/api/mahasiswa` dengan data kosong/salah (status 422 Unprocessable Content, pesan error validasi)
- [x] Test PUT/PATCH `/api/mahasiswa/{id}` dengan data valid (status 200 OK, data terupdate)
- [x] Test DELETE `/api/mahasiswa/{id}` (status 200 OK, data terhapus)
- [ ] Simpan screenshot bukti pengujian setiap endpoint di Postman

### 5. Antarmuka Pengguna (Frontend & Blade)
- [x] Buat route web di `routes/web.php` untuk menampilkan view utama
- [x] Buat file view `resources/views/mahasiswa/index.blade.php`
- [x] Muat pustaka CSS & JS yang dibutuhkan:
  - [x] Bootstrap 5 (CSS & JS Bundle)
  - [x] jQuery (CDN)
  - [x] SweetAlert2 (CDN)
- [x] Rancang komponen layout:
  - [x] Header / Navbar dengan judul **Data Mahasiswa**
  - [x] Tombol aksi **Tambah Mahasiswa**
  - [x] Tabel data Bootstrap responsif (No, NIM, Nama, Jurusan, Email, Aksi)
  - [x] Modal dialog Bootstrap untuk formulir tambah dan edit data

### 6. Integrasi AJAX (CRUD Tanpa Reload)
- [x] Atur CSRF Token pada header AJAX / meta tag HTML
- [x] **Read (GET)**: Buat fungsi JavaScript/AJAX untuk mengambil data dari API dan me-render baris tabel secara dinamis
- [x] **Create (POST)**:
  - [x] Kirim data formulir via AJAX POST
  - [x] Tangani respons sukses: tutup modal, reset form, reload isi tabel via AJAX, munculkan SweetAlert2
  - [x] Tangani respons error: tampilkan pesan validasi
- [x] **Update (PUT/PATCH)**:
  - [x] Ambil data baris / panggil GET by ID, isi ke field modal form edit
  - [x] Kirim data via AJAX PUT/PATCH ke `/api/mahasiswa/{id}`
  - [x] Tangani respons sukses: tutup modal, refresh tabel via AJAX, munculkan SweetAlert2
- [x] **Delete (DELETE)**:
  - [x] Tampilkan konfirmasi penghapusan SweetAlert2 saat tombol Hapus ditekan
  - [x] Jika dikonfirmasi, kirim request AJAX DELETE ke `/api/mahasiswa/{id}`
  - [x] Tangani respons sukses: refresh tabel via AJAX, munculkan notifikasi SweetAlert2
- [x] Pastikan tidak ada aksi CRUD yang menyebabkan halaman melakukan *full page reload*

### 7. Validasi & Penanganan Error
- [x] Validasi Frontend: Cek kelengkapan input wajib & format email sebelum AJAX dikirim
- [x] Validasi Backend:
  - [x] NIM: `required`, `max:20`, `unique:mahasiswa,nim`
  - [x] Nama: `required`, `max:100`
  - [x] Jurusan: `required`, `max:100`
  - [x] Email: `required`, `email`, `unique:mahasiswa,email`
- [x] Aturan pengecualian unik saat update (`unique:mahasiswa,nim,{id}`)
- [x] Tampilan pesan error validasi yang jelas bagi pengguna saat input tidak valid

### 8. Evaluasi Akhir & Dokumentasi
- [x] Uji fungsionalitas menyeluruh via automated Feature Tests (`tests/Feature/MahasiswaApiTest.php`: 11 passed, 57 assertions)
- [x] Pastikan responsivitas tampilan di layar desktop dan mobile
- [ ] Kumpulkan seluruh tangkapan layar (screenshot):
  - [ ] Bukti pengujian Postman (GET, POST, PUT, DELETE, 422, 404)
  - [ ] Bukti tampilan halaman utama & tabel
  - [ ] Bukti modal formulir (tambah & edit)
  - [ ] Bukti pop-up SweetAlert2 (sukses, gagal validasi, konfirmasi hapus)
- [ ] Dokumentasi rekaman layar / demo bahwa tabel terbarukan secara instan tanpa reload halaman
