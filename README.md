# Website Profil Perusahaan

Website profil perusahaan berbasis PHP native dan MySQL. Halaman publik menampilkan profil perusahaan, layanan, galeri, dan formulir kontak. Pengelolaan isi dilakukan melalui panel admin, sedangkan proses penyimpanan dan pengambilan data ditangani oleh berkas PHP di folder `api`.

## Fitur utama

- Halaman utama dengan profil perusahaan, layanan aktif, galeri, dan kontak
- Formulir pesan yang tersimpan ke database
- Login admin dengan sesi PHP
- Panel admin untuk mengelola profil, layanan, galeri, dan pesan masuk
- Unggah gambar galeri melalui panel admin
- Pengubahan kata sandi admin
- Tampilan responsif untuk desktop dan perangkat bergerak

## Teknologi

- PHP native
- MySQL atau MariaDB
- HTML
- CSS
- JavaScript

## Cara menjalankan secara lokal

1. Jalankan Apache dan MySQL melalui XAMPP atau server lokal lain.
2. Salin isi proyek ini ke folder `htdocs`, misalnya ke `htdocs/web-profile-perusahaan`.
3. Buat database MySQL. Nama bawaan pada konfigurasi adalah `web_perusahaan`.
4. Impor berkas `database.sql` ke database tersebut melalui phpMyAdmin.
5. Sesuaikan nilai `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` pada `api/config.php` dengan pengaturan MySQL lokal.
6. Pastikan folder `images/uploads` dapat ditulis oleh server web agar unggahan galeri berjalan.
7. Buka `http://localhost/web-profile-perusahaan` di peramban.
8. Panel admin dapat diakses melalui `http://localhost/web-profile-perusahaan/admin/login.php`.

Akun admin awal dibuat melalui data pada database. Kredensial tidak dicantumkan dalam repositori ini. Untuk keterangan pemasangan yang lebih rinci, lihat `README_PRODUKSI.txt`.

## Struktur folder

```text
.
├── admin/              Panel dan autentikasi admin
├── api/                Konfigurasi serta proses data
├── css/                Berkas gaya tampilan
├── images/uploads/     Gambar galeri yang diunggah
├── js/                 JavaScript halaman publik
├── database.sql        Struktur dan data awal database
├── index.php           Halaman utama
└── README_PRODUKSI.txt Panduan pemasangan produksi
```

## Catatan

Data yang disertakan dalam proyek ini merupakan data dummy untuk keperluan demo dan pembelajaran. Sesuaikan isi profil, layanan, galeri, dan konfigurasi database sebelum digunakan pada lingkungan sebenarnya.

## Lisensi

Hak cipta proyek ini dilindungi. Ketentuan penggunaan dapat dibaca pada berkas [LICENSE](LICENSE).
