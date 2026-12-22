# InventarisKu - Sistem Manajemen Inventaris Barang

Proyek tugas mata kuliah **Pemrograman Web Dasar**.

- Nama: [Alvino Aditya Putra]
- NIM: [2511102441280]
- Kelas: [Reguler B]

## Deskripsi

InventarisKu adalah aplikasi web untuk mencatat barang dan stoknya. Pengguna dapat
mengelola kategori dan barang (lengkap dengan foto), mencatat stok masuk dan keluar
beserta riwayatnya, melihat status ketersediaan (Tersedia, Menipis, Habis), serta
mencari dan memfilter barang.

## Fitur

- Register, login, dan logout dengan session, password disimpan dengan `password_hash()`
- Proteksi halaman: seluruh halaman di folder `pages/` hanya dapat dibuka setelah login
- CRUD kategori dan barang (dua tabel berelasi), kategori yang masih dipakai tidak dapat dihapus
- Dashboard dengan kartu ringkasan dan status ketersediaan barang (Tersedia, Menipis, Habis)
- Pencarian nama barang (`LIKE`) dan filter berdasarkan kategori
- Upload foto barang dengan validasi ekstensi, ukuran (maks. 2 MB), dan isi file
- Pencatatan stok masuk dan keluar dengan riwayat transaksi
- Tampilan responsif (Flexbox, Grid, dan Media Queries)
- Keamanan dasar: Prepared Statements (PDO) dan `htmlspecialchars()`

## Teknologi

HTML5, CSS3 (native, tanpa framework), PHP native (PDO), MySQL/MariaDB.

## Cara Instalasi di Localhost

1. Pasang **XAMPP** dengan PHP 8.x, lalu jalankan **Apache** dan **MySQL**.
2. Salin folder `project-web` ke folder web server:
   - XAMPP: `C:\xampp\htdocs\`
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), klik tab **Import** (pada halaman
   utama, bukan di dalam database), pilih file `database.sql`, lalu klik **Import**.
   Database `db_inventaris` akan dibuat otomatis beserta data contoh.
4. Periksa `config/koneksi.php`. Pengaturan bawaan XAMPP adalah user `root` dengan
   password kosong. Ubah jika pengaturan MySQL berbeda.
5. Buka `http://localhost/project-web/` di browser.
6. Pastikan folder `assets/uploads/` dapat ditulis oleh web server

## Akun Demo

| Username | Password |
|----------|----------|
| admin    | admin123 |

## Struktur Folder

```
project-web/
├── assets/
│   ├── css/style.css
│   └── uploads/                # foto yang diunggah (.htaccess melarang eksekusi PHP)
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── config/
│   └── koneksi.php             # koneksi database dan fungsi bantu
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── cek_login.php           # proteksi halaman dengan session
│   └── form_barang.php         # form yang dipakai tambah dan edit barang
├── pages/
│   ├── dashboard.php           # daftar barang, pencarian, dan filter
│   ├── tambah.php              # tambah barang
│   ├── edit.php                # ubah barang
│   ├── hapus.php               # hapus barang
│   ├── kategori.php            # daftar dan tambah kategori
│   ├── kategori_edit.php
│   ├── kategori_hapus.php
│   └── stok.php                # stok masuk, keluar, dan riwayat
├── database.sql                # ekspor database
├── index.php                   # halaman beranda
├── README.md
└── .gitignore
```

## Catatan

- Foto contoh tidak disertakan. Fitur upload dapat dicoba lewat Tambah Barang atau Edit Barang.
- Mengubah stok lewat halaman Edit Barang berfungsi sebagai koreksi stok dan tidak
  masuk ke riwayat. Transaksi harian dicatat lewat menu Stok.