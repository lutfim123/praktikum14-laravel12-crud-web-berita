# Web Berita - Tugas Pertemuan 11

Proyek ini dibangun menggunakan **Laravel 12** sebagai bagian dari pemenuhan tugas **Pertemuan 11** dengan fokus implementasi pada:
1. **Blade Laravel** (Templating Engine)
2. **Auth Laravel** (Sistem Otentikasi Pengguna)
3. **Integrasi Template SB Admin 2** (Layout Admin)

---

## 🛠️ Fitur & Implementasi

### 1. Blade Laravel
Menggunakan fitur inheritance dan komponen Blade Laravel (`@extends`, `@section`, `@yield`, `@include`) untuk memisahkan tata letak halaman front-end dan back-end agar kode lebih modular dan mudah dikelola.

### 2. Laravel Auth
Sistem otentikasi login, register, dan manajemen sesi pengguna yang diimplementasikan menggunakan paket resmi `laravel/ui` dengan UI berbasis Bootstrap.

### 3. Integrasi SB Admin 2
Integrasi penuh template bootstrap **SB Admin 2** pada halaman dashboard admin. Halaman admin dilindungi oleh middleware `auth` untuk membatasi akses hanya kepada pengguna yang telah login.

---

## 📁 Struktur Folder Utama & Halaman

Berikut adalah struktur file penting yang dikembangkan untuk tugas ini:

- **Routing** (`routes/web.php`):
  - Halaman Utama (Welcome): `/`
  - Halaman Login & Register: `/login`, `/register`
  - Halaman Home (User): `/home`
  - Halaman Dashboard Admin: `/admin/dashboard` (Menggunakan middleware `auth`)

- **Views** (`resources/views/`):
  - `layouts/app.blade.php` - Layout dasar otentikasi & user interface default.
  - `admin/layouts/app.blade.php` - Layout utama Admin berbasis SB Admin 2.
  - `admin/dashboard.blade.php` - Halaman utama dashboard admin yang mewarisi layout SB Admin 2.
  - `auth/` - Berisi file tampilan login, register, reset password, dan verifikasi.

- **Aset SB Admin 2** (`public/sbadmin2/`):
  - CSS, JS, dan vendor file (FontAwesome, jQuery, Bootstrap) dari SB Admin 2.

---

## 🚀 Cara Menjalankan Proyek

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek ini di lingkungan lokal Anda:

### 1. Klon Repositori & Masuk ke Direktori
```bash
git clone <repository_url>
cd web-berita
```

### 2. Instalasi Dependensi PHP & Node.js
```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan (.env)
Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda:
```bash
copy .env.example .env
```
Buat file database SQLite jika Anda menggunakan driver default:
```bash
# Untuk SQLite (default Laravel 12)
touch database/database.sqlite
```

### 4. Generate App Key
```bash
php artisan key:generate
```

### 5. Jalankan Migrasi Database
```bash
php artisan migrate
```

### 6. Jalankan Server Lokal & Asset Bundler
Jalankan perintah berikut untuk menjalankan server pengembangan Laravel beserta Vite secara bersamaan:
```bash
composer run dev
```
Atau secara terpisah:
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

Akses aplikasi di browser melalui alamat [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## 👤 Identitas Tugas
* **Pertemuan**: 11
* **Dosen Pengampu**: Edwin Hari Agus Prastyo
* **Topik Utama**: Blade Laravel, Auth Laravel, Integrasi Template SB Admin 2
