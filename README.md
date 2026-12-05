# Lab10Web
# Praktikum 10 – PHP OOP dan Framework Modular

## 1. Deskripsi Project

Project ini merupakan hasil Praktikum 10 Pemrograman Web yang menerapkan konsep Object-Oriented Programming (OOP) menggunakan PHP.

Aplikasi yang dibuat adalah **Aplikasi Data Mahasiswa**, yaitu aplikasi sederhana untuk mengelola data mahasiswa menggunakan database MySQL.

Project ini menerapkan konsep class dan object, class library Form dan Database, serta struktur aplikasi modular dengan sistem routing.

Fitur aplikasi:
- Menambahkan data mahasiswa.
- Menampilkan data mahasiswa.
- Mengubah data mahasiswa.
- Menghapus data mahasiswa.
- Navigasi menggunakan sidebar.
- Sistem routing menggunakan front controller.
- Penanganan halaman yang tidak ditemukan (404).

## 2. Kebutuhan Perangkat

Perangkat lunak yang digunakan:
- Windows
- XAMPP
- PHP
- MySQL
- Visual Studio Code
- Web Browser

## 3. Instalasi Project

1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Salin folder project ke direktori `C:\xampp\htdocs\`.
4. Pastikan nama folder project adalah `lab10_php_oop`.
5. Buka folder project menggunakan Visual Studio Code.
6. Akses phpMyAdmin melalui `http://localhost/phpmyadmin`.

## 4. Konfigurasi Database

Nama database:

`db_name`

Nama tabel:

`mahasiswa`

Tabel mahasiswa digunakan untuk menyimpan data dengan kolom:
- id
- nama
- email
- password
- tanggal_lahir
- jenis_kelamin
- agama
- hobi
- alamat
- created_at

Konfigurasi koneksi database terdapat pada file `config.php`.

```php
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "db_name");
```

Sesuaikan konfigurasi tersebut dengan database lokal yang digunakan.

## 5. Struktur Folder

```text
lab10_php_oop/
│
├── class/
│   ├── Form.php
│   └── database.php
│
├── module/
│   └── mahasiswa/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       ├── hapus.php
│       ├── simpan.php
│       └── proses_update.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── config.php
├── index.php
├── .htaccess
├── style.css
│
├── mobil.php
├── mahasiswa.php
├── form_input.php
├── proses_form.php
├── data_mahasiswa.php
├── edit_mahasiswa.php
├── update_mahasiswa.php
├── hapus_mahasiswa.php
└── test_koneksi.php
```

## 6. Daftar Route

| Route | Fungsi |
|---|---|
| `/mahasiswa/index` | Menampilkan data mahasiswa |
| `/mahasiswa/tambah` | Menampilkan form tambah data |
| `/mahasiswa/simpan` | Memproses penyimpanan data |
| `/mahasiswa/ubah?id=ID` | Menampilkan form edit data |
| `/mahasiswa/proses_update` | Memproses perubahan data |
| `/mahasiswa/hapus?id=ID` | Menghapus data mahasiswa |

Route dikelola melalui file `index.php` menggunakan sistem whitelist.

## 7. Cara Menjalankan Aplikasi

Pastikan Apache dan MySQL sudah aktif pada XAMPP.

Buka browser dan akses:

`http://localhost/lab10_php_oop/`

Untuk menampilkan daftar mahasiswa:

`http://localhost/lab10_php_oop/mahasiswa/index`

## 8. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan seluruh fitur aplikasi berjalan dengan baik.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Menampilkan data mahasiswa (Read) | Berhasil |
| 2 | Menambahkan data mahasiswa (Create) | Berhasil |
| 3 | Mengubah data mahasiswa (Update) | Berhasil |
| 4 | Menghapus data mahasiswa (Delete) | Berhasil |
| 5 | Navigasi sidebar | Berhasil |
| 6 | Pengujian route tidak valid (404) | Berhasil |
| 7 | Koneksi database | Berhasil |

## 9. Dokumentasi Screenshot

Dokumentasi screenshot praktikum disimpan pada folder `screenshots`.

## Dokumentasi Screenshot

### 1. Class Mobil
![Class Mobil](screenshots/01-class-mobil.png.jpg)

### 2. Class Form
![Class Form](screenshots/02-class-form.png.jpg)

### 3. Penggunaan Form
![Penggunaan Form](screenshots/03-hasil-form.png.jpg)

### 4. Koneksi Database
![Koneksi Database](screenshots/04-class-database.png.jpg)

### 5. Struktur Folder
![Struktur Folder](screenshots/05-struktur-folder.png.jpg)

### 6. Template Header
![Template Header](screenshots/06-template-header.png.jpg)

### 7. Template Sidebar
![Template Sidebar](screenshots/07-template-sidebar.png.jpg)

### 8. Template Footer
![Template Footer](screenshots/08-template-footer.png.jpg)

### 9. Sistem Routing
![Sistem Routing](screenshots/09-sistem-routing.png.jpg)

### 10. Konfigurasi .htaccess
![Konfigurasi .htaccess](screenshots/10-konfigurasi-htaccess.png.jpg)

### 11. Read Data
![Read Data](screenshots/11-read-data-mahasiswa.png.jpg)

### 12. Create Data
![Create Data](screenshots/12-create-tambah-data.png.jpg)

### 13. Update Data
![Update Data](screenshots/13-update-edit-data.png.jpg)

### 14. Delete Data
![Delete Data](screenshots/14-delete-hapus-data.png.jpg)

### 15. Pengujian Halaman 404
![Halaman 404](screenshots/15-pengujian-halaman-404.png.jpg)

## 10. Kendala dan Solusi

Beberapa kendala yang ditemukan selama pengerjaan praktikum:

**1. Koneksi Database Gagal**

Solusi: Memeriksa konfigurasi database pada `config.php` dan memastikan MySQL berjalan melalui XAMPP.

**2. Halaman Tidak Ditemukan (404)**

Solusi: Memeriksa daftar route pada `index.php` dan memastikan alamat URL sesuai dengan route yang terdaftar.

**3. URL Rewrite Tidak Berjalan**

Solusi: Mengaktifkan modul `mod_rewrite` pada Apache dan memastikan konfigurasi `.htaccess` sudah sesuai.

**4. CSS Tidak Tampil**

Solusi: Memeriksa lokasi file CSS dan memastikan alamat file pada template sudah benar.

## 11. Kesimpulan

Melalui Praktikum 10, konsep dasar PHP OOP dan framework modular dapat diterapkan pada aplikasi pengelolaan data mahasiswa.

Aplikasi berhasil menerapkan class dan object, class library Form dan Database, operasi CRUD, template, serta sistem routing menggunakan front controller dan `.htaccess`.

Seluruh fitur utama telah diuji dan berjalan dengan baik.