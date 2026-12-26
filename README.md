# Lembar Kedua

> *"Buku Bekas, Cerita Baru"* — Aplikasi web *marketplace* buku bekas maupun baru antar mahasiswa dan pecinta buku.

**Lembar Kedua** adalah aplikasi web berbasis **Laravel 12** dengan arsitektur MVC, database **MySQL**, dan antarmuka **Blade + Bootstrap 5**. Aplikasi ini dirancang untuk mendukung ekosistem jual-beli buku multi-peran (`pembeli`, `penjual`, dan `admin`), mulai dari penelusuran katalog, permintaan judul buku (*book request*), hingga pengelolaan pesanan yang tercatat rapi dalam satu tempat.

## 1. Latar Belakang & Tujuan Proyek

* **Masalah yang Diangkat:**
  * Harga buku baru (terutama buku bahasa Inggris dan impor) relatif mahal bagi mahasiswa.
  * Buku lama sering menumpuk di rak, padahal masih dicari oleh pembaca lain.
  * Jual-beli melalui grup *chat* membuat informasi cepat tenggelam, sulit mencari judul tertentu, dan tidak memiliki riwayat transaksi.
* **Solusi & Tujuan:**
  * Menyediakan katalog buku yang terstruktur dengan filter kategori, kondisi, bahasa, dan pencarian judul/penulis.
  * Memudahkan penjual mengunggah dan mengelola koleksi bukunya sendiri.
  * Memfasilitasi pemesanan buku yang terlacak statusnya hingga selesai serta papan permintaan buku (*book request*).
* **Lokalisasi:** Mendukung pengalihan bahasa (**Indonesia / Inggris**) melalui file terjemahan (`messages`).

## 2. Keputusan Kunci & Cakupan Aplikasi

* **Cakupan Fitur:** 4 modul CRUD (**Buku**, **Kategori**, **Pengguna**, **Permintaan Buku**) dan 1 modul transaksi (**Pemesanan**).
* **Pembayaran:** Dikonfirmasi **secara manual oleh penjual**, tanpa *payment gateway* otomatis.
* **Kondisi Buku:** Aplikasi mendukung jual-beli buku **baru maupun bekas**, dan setiap penjual dapat menjual keduanya.

## 3. Tech Stack

| Lapisan | Teknologi / Komponen | Peran |
| :--- | :--- | :--- |
| **Backend** | PHP & **Laravel 12** (MVC, Eloquent ORM, Middleware) | Routing, validasi, autentikasi, pembatasan *role*, logika bisnis, transaksi DB |
| **Database** | **MySQL** | Penyimpanan data pengguna, kategori, buku, pesanan, dan *request* |
| **Frontend** | Blade Template, **Bootstrap 5**, JavaScript | Rendering halaman, komponen UI responsif, *filter*/AJAX & *preview* |
| **Storage** | Laravel Public Storage | Penyimpanan dan penyajian file sampul buku |

## 4. Peran Pengguna & Matriks Hak Akses

| Peran | Kemampuan Utama |
| :--- | :--- |
| **Guest** | Menjelajahi katalog, mencari/memfilter buku, melihat detail buku, serta mengakses halaman *login* dan *register*. |
| **Pembeli** | Membuat & mengelola *book request* miliknya, melakukan *checkout* dan membuat pesanan, memantau riwayat pesanan, serta membatalkan pesanan yang masih berstatus awal/menunggu (`pending`). |
| **Penjual** | Mengelola katalog buku miliknya (tambah, ubah, hapus, unggah sampul), memantau pesanan masuk, menyetujui/memperbarui status pesanan. |
| **Admin** | Mengelola seluruh data buku, kategori (`CategoryController`), dan akun pengguna (`UserController`). |

## 5. Arsitektur & Modul Utama

### Controllers

* **`AuthController`:** Registrasi akun (dengan pemilihan peran yang diizinkan), *login*, regenerasi *session*, dan *logout*.
* **`BookController`:**
  * *Publik:* Katalog (`index`) dengan pencarian, filter kategori/bahasa, paginasi, serta dukungan pembaruan *grid* (AJAX `_grid`); halaman detail buku (`show`).
  * *Manajemen:* Alur CRUD (`manage`, `create`, `process`, `edit`, `update`, `delete`), validasi file gambar, dan pembersihan file sampul lama saat diperbarui/dihapus.
* **`OrderController`:** Daftar pesanan (menyesuaikan konteks pembeli vs. penjual), halaman *checkout*, pembuatan pesanan, dan pengelolaan perubahan status transaksi.
* **`BookRequestController`:** Papan permintaan buku komunitas (membuat, memperbarui, menghapus, dan menandai status pemenuhan) dengan pembatasan kepemilikan.
* **`CategoryController`:** Pengelolaan kategori buku (CRUD) beserta perlindungan agar kategori yang masih dipakai tidak terhapus sembarangan.
* **`UserController`:** Manajemen pengguna untuk admin (CRUD) dengan pengamanan dasar terhadap penghapusan akun aktif sendiri.

### Views & Komponen Antarmuka

* **`layout/master.blade.php`:** Kerangka utama (navbar, area notifikasi/flash, konten utama `@yield`/`@section`, footer, serta *stack* script).
* **Modul Katalog & Form Buku (`book/`):** Tampilan *grid* katalog, detail buku, serta form unggah/ubah data dan *preview* sampul.
* **Modul Transaksi & Request:** Halaman *checkout*, daftar pesanan, dan papan *book request*.
* **Modul Admin:** Halaman manajemen kategori dan pengguna.

## 6. Gambaran Data & Relasi Inti

* **`users`:** Identitas akun, kredensial, dan peran (`pembeli`, `penjual`, `admin`).
* **`categories`:** Master kategori buku (berelasi *one-to-many* ke `books`).
* **`books`:** Informasi buku (judul, penulis, kondisi, bahasa, harga, stok, foto sampul, relasi ke kategori dan penjual).
* **`orders`:** Catatan transaksi pembelian (relasi ke pembeli, penjual, dan buku, jumlah, total harga, status pesanan).
* **`book_requests`:** Daftar permintaan judul buku dari pengguna beserta statusnya (`open` / `fulfilled`).

## 7. Alur Bisnis Utama

1. **Penerbitan Listing:** Penjual mengunggah buku (baru atau bekas) beserta foto sampul dan stok awal; data tampil di katalog setelah tersimpan.
2. **Penemuan Buku:** Pengguna membuka katalog, menyaring berdasarkan kategori/bahasa atau kata kunci, lalu masuk ke halaman detail buku.
3. **Pemesanan & Transaksi:** Pembeli memesan buku yang tersedia → penjual menyetujui pesanan (pembayaran dikonfirmasi manual) → pesanan selesai dan stok buku berkurang (`pending` → `confirmed` → `completed` / `cancelled`).
4. **Permintaan Buku:** Jika judul belum tersedia, pembeli memasang *book request* agar dapat disediakan oleh penjual/komunitas.

## 8. Struktur Direktori (Ringkas)

```text
lembar-kedua/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── BookController.php
│   │   │   ├── BookRequestController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── Controller.php
│   │   │   ├── OrderController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       ├── CheckRole.php
│   │       └── SetLocale.php
│   ├── Models/
│   │   ├── Book.php
│   │   ├── BookRequest.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   ├── cache/
│   ├── app.php
│   └── providers.php
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── LembarKeduaSeeder.php
├── lang/
│   ├── en/
│   │   ├── messages.php
│   │   └── validation.php
│   └── id/
│       ├── messages.php
│       └── validation.php
├── public/
│   ├── bootstrap-5.3.8-dist/
│   ├── .htaccess
│   ├── favicon.ico
│   ├── index.php
│   └── robots.txt
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── book/
│       │   ├── _grid.blade.php
│       │   ├── about.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   ├── manage.blade.php
│       │   └── show.blade.php
│       ├── category/
│       │   └── index.blade.php
│       ├── layout/
│       │   ├── bootstrapcss.blade.php
│       │   ├── footer.blade.php
│       │   ├── header.blade.php
│       │   └── master.blade.php
│       ├── order/
│       │   ├── checkout.blade.php
│       │   └── index.blade.php
│       ├── request/
│       │   └── index.blade.php
│       ├── user/
│       │   └── index.blade.php
│       └── welcome.blade.php
├── routes/
│   ├── console.php
│   └── web.php
├── storage/
├── tests/
├── vendor/
├── .env
├── .env.example
├── .editorconfig
├── .gitattributes
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── phpunit.xml
├── README.md
└── vite.config.js
```

## 9. Panduan Instalasi & Menjalankan

### Prasyarat

* PHP (sesuai versi Laravel 12) & ekstensi umum (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
* Composer
* MySQL / MariaDB

### Langkah Instalasi

1. **Masuk ke folder proyek & instal dependensi PHP**

   ```bash
   composer install
   ```

2. **Siapkan file konfigurasi lingkungan (opsional / bila perlu)**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   *(Di Windows PowerShell/CMD, gunakan `copy .env.example .env` jika `cp` tidak tersedia).*

3. **Konfigurasi database**

   * Buat database baru di MySQL (misalnya `lembar_kedua`).
   * Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di file `.env`.

4. **Jalankan migrasi tabel**

   ```bash
   php artisan migrate
   ```

5. **Hubungkan storage publik (opsional / bila perlu)**

   ```bash
   php artisan storage:link
   ```

   Jalankan hanya jika gambar sampul di `storage/app/public` belum tampil melalui URL publik.

6. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Buka URL yang tampil di terminal (umumnya `http://127.0.0.1:8000`).

## 10. Tim Pengembang

* **Cecilia Euginia** — 2802412276
* **Cindy Soputri** — 2802420510
* **David** — 2802438432