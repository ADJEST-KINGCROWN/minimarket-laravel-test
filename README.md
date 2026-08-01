# Aplikasi Mini-Market Sederhana (Laravel)

Aplikasi web katalog minimarket sederhana yang dibangun menggunakan framework Laravel untuk menampilkan katalog produk, penyaringan berdasarkan kategori, dan pagination.

## 🚀 Fitur Utama
* **Katalog Produk**: Menampilkan Nama Produk, Harga, Stok, dan Nama Kategori dalam bentuk Cards yang rapi dan responsif.
* **Filter Kategori**: Fitur penyaring produk di bagian atas halaman berdasarkan kategori.
* **Pagination**: Pembagian halaman katalog produk.
* **Desain Responsif**: Tampilan modern menggunakan CDN Bootstrap 5[cite: 1].

---

## 🛠️ Prasyarat Sistem
Sebelum menjalankan aplikasi, pastikan sistem Anda telah terpasang:
* PHP >= 8.2
* Composer
* Web Server & Database MySQL (XAMPP / Laragon)
* Git

---

## 📊 Struktur Database
Aplikasi ini menggunakan dua tabel utama[cite: 1]:
1. **`categories`**: `id`, `name`[cite: 1]
2. **`products`**: `id`, `category_id`, `name`, `price`, `stock`[cite: 1]

---

## ⚙️ Langkah-Langkah Instalasi

1. Clone Repository
```bash
git clone <URL_REPOSITORY_GITHUB_ANDA>
cd minimarket-app

2. Install Dependency Composer
```bash
composer install

3. Konfigurasi Environment File (.env)
Salin file .env.example menjadi .env:
```bash
cp .env.example .env

cuplikan kode :
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=minimarket_db
DB_USERNAME=root
DB_PASSWORD=

4. Generate Application Key
php artisan key:generate

5. Migrasi Database & Seeding
Pastikan database bernama minimarket_db sudah dibuat di MySQL/phpMyAdmin, kemudian jalankan perintah berikut untuk membuat tabel dan mengisinya dengan 5 kategori & 25 produk dummy:

```bash
php artisan migrate --seed

6. Jalankan Aplikasi
Jalankan server lokal Laravel:
```bash
php artisan serve
Akses aplikasi melalui browser di alamat: http://127.0.0.1:8000
