# [Judul Aplikasi]: Case [NN] [Nama Case]

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | [Albert Cahayadi] |
| NPM | [2327250014] |
| Case | [08]: [Booking Lapangan Futsal] |

## Deskripsi Aplikasi

Aplikasi ini dibuat untuk membantu mengelola booking lapangan futsal. Dengan tampilan yang interaktif namun sederhana, pengguna dapat dengan mudah menggunakannya untuk melakukan booking lapangan futsal. Tidak hanya itu, admin juga dapat mengelola beberapa fitur yang ada, seperti Verifikasi pendaftaran akun, Verifikasi transaksi, pembayaran (terima/tolak)
, hingga mengelola pengumuman.

## Fitur Utama

**Pelanggan**
- [✓] Pendaftaran akun dan melihat status pendaftaran
- [✓] Login
- [✓] [Transaksi utama sesuai case]
- [✓] Melihat status transaksi
- [✓] Konfirmasi pembayaran
- [✓] Melihat pengumuman

**Admin**
- [✓] Login
- [✓] Verifikasi pendaftaran akun (terima/tolak)
- [✓] Verifikasi transaksi (terima/tolak)
- [✓] Verifikasi pembayaran (terima/tolak)
- [✓] Kelola pengumuman (tambah, ubah, hapus)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | [PHP 8.3.37] |
| Laravel | [Laravel Framework 13.44.1] |
| Database | MySQL [10.11.19-MariaDB], users, fields, bookings, payments, announcements|
| Framework CSS | [Bootstrap 5] |
| Library tambahan | [Bootstrap Icons, SweetAlert2, Laravel Storage] |

## Struktur Database
Proyek LSP FUTSAL menggunakan database MySQL dengan lima tabel utama, yaitu users, fields, bookings, payments, dan announcements. Tabel users menyimpan informasi akun admin dan pelanggan, tabel fields menyimpan informasi lapangan futsal, tabel bookings menyimpan data pemesanan lapangan, tabel payments menyimpan informasi pembayaran, sedangkan tabel announcements menyimpan pengumuman yang dikelola oleh admin. Relasi antartabel meliputi hubungan one-to-many antara users dan bookings, fields dan bookings, serta users dan announcements. Selanjutnya, tabel bookings memiliki hubungan one-to-one dengan payments.
Announcement belongsTo User melalui admin_id.

![Diagram ERD](image.png)

## Instalasi

```bash
# Clone repository
git clone [https://github.com/KasaneTetoh/case-08-2327250014.git]
# Masuk ke folder proyek
cd LSP
# Install dependency Laravel
composer install
# Salin konfigurasi environment
cp .env.example .env
# Generate application key
php artisan key:generate
# atur koneksi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lsp_futsal
DB_USERNAME=root
DB_PASSWORD=
# Buat database
Buat database lsp_futsal terlebih dahulu melalui phpMyAdmin
# Jalankan migration dan seeder
php artisan migrate --seed
# Hubungkan storage
php artisan storage:link
# Jalankan server Laravel
php artisan serve
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | [admin@lspfutsal.com] | [Admin12345!] |
| Pelanggan | [customer@lspfutsal.com] | [Customer123!] |

## Dependensi
Dependensi utama proyek menggunakan Laravel Framework versi 13.44.1 sebagai framework pengembangan aplikasi berbasis PHP dan MySQL. Composer digunakan untuk mengelola dependensi backend, sedangkan NPM dapat digunakan untuk mengelola kebutuhan frontend apabila diperlukan. Bootstrap 5 digunakan untuk desain antarmuka, Bootstrap Icons untuk ikon, SweetAlert2 untuk notifikasi, dan JavaScript Native bersama Fetch API untuk mendukung komunikasi data secara asynchronous. Selain itu, Eloquent ORM digunakan untuk mengelola relasi dan operasi database, sedangkan Laravel Storage digunakan untuk pengelolaan file gambar lapangan futsal.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| [ChatGPT] | [migration, implementasi autentikasi dan otorisasi, pengembangan fitur CRUD, sistem booking dan pembayaran, UI, debugging] | [https://chatgpt.com/share/6b0e517e-bfdc-83ec-a0c7-7c3f93effbc6
[ChatGPT] | [] | https://chatgpt.com/share/6b0e51c9-723c-83ec-acb0-67bacb016fff
[ChatGPT] | [] | https://chatgpt.com/share/6b0e5209-23f8-83ec-b2b3-fb8c16ee5cf0] |

## Screenshot
[screenshot halaman utama aplikasi.]
![alt text](image-4.png)
![alt text](image-3.png)