# 🌱 EcoPick

EcoPick adalah aplikasi berbasis **Laravel** yang memudahkan masyarakat melaporkan titik sampah di lingkungan sekitar. Laporan yang dikirim akan masuk ke dashboard admin untuk dipantau dan dikelola hingga proses penanganannya selesai.

## ✨ Fitur

* Upload laporan sampah.
* Melampirkan foto sebagai bukti.
* Monitoring laporan melalui dashboard admin.
* Manajemen status laporan.
* Tampilan antarmuka yang responsif.

## 🛠️ Teknologi

* Laravel
* PHP 8.2+
* SQLite / MySQL
* Tailwind CSS
* Vite

## 📋 Persyaratan

Pastikan perangkat telah terpasang:

* PHP 8.2 atau lebih baru
* Composer
* Node.js & npm
* Git

## 🚀 Instalasi

### 1. Clone repository

```bash
git clone https://github.com/username/ecopick.git
cd ecopick
```

### 2. Install dependency PHP

```bash
composer install
```

### 3. Install dependency JavaScript

```bash
npm install
```

### 4. Salin file environment

```bash
cp .env.example .env
```

> **Windows (Command Prompt)**

```cmd
copy .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Konfigurasi database

Sesuaikan konfigurasi database pada file `.env`.

Contoh menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

Lalu buat file database:

```bash
touch database/database.sqlite
```

> **Windows**

```cmd
type nul > database\database.sqlite
```

### 7. Jalankan migrasi database

```bash
php artisan migrate
```

### 8. Jalankan database seeder

```bash
php artisan db:seed
```

> Atau jalankan migrasi sekaligus seeder dengan satu perintah:

```bash
php artisan migrate --seed
```

### 9. Buat symbolic link untuk storage

Perintah ini diperlukan agar file yang diunggah (misalnya foto laporan) dapat diakses melalui browser.

```bash
php artisan storage:link
```

### 10. Jalankan Vite

```bash
npm run dev
```

### 11. Jalankan server Laravel

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

## 📂 Struktur Singkat

```
app/
database/
public/
resources/
routes/
storage/
```

## 🤝 Kontribusi

Kontribusi sangat terbuka. Silakan melakukan fork repository, membuat branch baru, kemudian mengirimkan Pull Request.

## 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan aplikasi pelaporan sampah menggunakan Laravel.
