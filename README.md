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
| **Seed Data** | Laravel Seeder (`LembarKeduaSeeder`) | Pengisian data awal/contoh ke database |

## 4. Peran Pengguna & Matriks Hak Akses

| Peran | Kemampuan Utama |
| :--- | :--- |
| **Guest** | Menjelajahi katalog, mencari/memfilter buku, melihat detail buku, mengganti bahasa (`ID`/`EN`), serta mengakses halaman *login* dan *register*. |
| **Pembeli** | Membuat, mengubah, menghapus, dan memperbarui status *book request* miliknya, melakukan *checkout* dan membuat pesanan, memantau riwayat pesanan, serta membatalkan pesanan yang masih berstatus `pending`. |
| **Penjual** | Melihat papan *book request* (dan meneruskan judul ke form unggah buku), mengelola katalog buku miliknya (tambah, ubah, hapus, unggah sampul opsional), memantau pesanan masuk, serta memperbarui status pesanan (`confirmed`, `completed`, atau `cancelled`). |
| **Admin** | Mengelola seluruh data buku (`BookController`), kategori (`CategoryController`), dan akun pengguna (`UserController`). Admin **tidak** mengakses route `/requests` dan `/orders`. |

## 5. Arsitektur & Modul Utama

### Controllers

* **`AuthController`:** Registrasi akun (dengan pemilihan peran `pembeli` atau `penjual`), *login*, regenerasi *session*, dan *logout*. Route *login* dan *register* dilengkapi *rate limiting* (`throttle:6,1`).
* **`BookController`:**
  * *Publik:* Katalog (`index`) dengan pencarian, filter kategori/bahasa, paginasi (8 item/halaman), serta dukungan pembaruan *grid* via AJAX (`_grid`); halaman detail buku (`show`).
  * *Manajemen:* Alur CRUD (`manage`, `create`, `process`, `edit`, `update`, `delete`), validasi file gambar (`jpg`, `jpeg`, `png`, `webp`, maks 2 MB, opsional), dan penghapusan file sampul lama saat diperbarui/dihapus.
* **`OrderController`:** Daftar pesanan (menyesuaikan konteks pembeli vs. penjual), halaman *checkout*, pembuatan pesanan (`process`), dan perubahan status transaksi (`status`) menggunakan `DB::transaction` dan `lockForUpdate`.
* **`BookRequestController`:** Papan permintaan buku komunitas (membuat, memperbarui termasuk status `open`/`fulfilled`, dan menghapus) dengan pembatasan kepemilikan (`user_id == auth()->id()`).
* **`CategoryController`:** Pengelolaan kategori buku (CRUD) dengan perlindungan agar kategori yang masih memiliki buku tidak dapat dihapus.
* **`UserController`:** Manajemen pengguna untuk admin (CRUD) dengan pengamanan agar admin tidak dapat menghapus akunnya sendiri.

### Middleware

* **`SetLocale`:** Membaca `session('locale')` dan menerapkan `App::setLocale()` pada setiap request *web*.
* **`CheckRole`:** Memvalidasi peran pengguna yang sedang login terhadap parameter *role* route; mengembalikan `403` jika tidak diizinkan.

### Views & Komponen Antarmuka

* **`layout/master.blade.php`:** Kerangka utama (navbar, area notifikasi/flash dengan *auto-dismiss*, konten utama `@yield`/`@section`, footer, serta *stack* script).
* **Modul Katalog & Form Buku (`book/`):** Tampilan *grid* katalog (`_grid.blade.php`), detail buku, serta form unggah/ubah data dan *live preview* sampul.
* **Modul Transaksi & Request:** Halaman *checkout* (dengan estimasi subtotal real-time), daftar pesanan (dilengkapi tautan WhatsApp otomatis), dan papan *book request*.
* **Modul Admin:** Halaman manajemen kategori dan pengguna berbasis modal.

## 6. Gambaran Data & Relasi Inti

* **`users`:** Identitas akun, kredensial (`password` di-*hash*), nomor telepon, dan peran (`pembeli`, `penjual`, `admin`). Relasi: `hasMany` ke `books`, `bookRequests`, dan `orders`.
* **`categories`:** Master kategori buku. Relasi: `hasMany` ke `books`.
* **`books`:** Informasi buku (judul, penulis, kondisi, bahasa, harga, stok, foto sampul `image` yang bersifat *nullable*, deskripsi). Relasi: `belongsTo` ke `User` (`seller` via `user_id`), `belongsTo` ke `Category`, dan `hasMany` ke `Order`.
* **`orders`:** Catatan transaksi pembelian (jumlah, total harga, alamat pengiriman, status pesanan). Relasi: `belongsTo` ke `User` (`buyer` via `user_id`) dan `belongsTo` ke `Book` (`book_id`). Data penjual diakses melalui relasi `book.seller`.
* **`book_requests`:** Daftar permintaan judul buku dari pengguna beserta catatan dan status (`open` / `fulfilled`). Relasi: `belongsTo` ke `User`.

## 7. Alur Bisnis Utama

1. **Penerbitan Listing:** Penjual mengunggah buku (baru atau bekas) beserta stok awal dan foto sampul (opsional; jika kosong akan menampilkan gambar *placeholder*).
2. **Penemuan Buku:** Pengguna membuka katalog, menyaring berdasarkan kategori/bahasa atau kata kunci, lalu masuk ke halaman detail buku.
3. **Pemesanan & Transaksi:**
   * Pembeli membuat pesanan dari halaman *checkout* → status awal `pending` (**stok belum dikurangi**).
   * Penjual mengonfirmasi pembayaran manual → status berubah `pending` → `confirmed` (atau `cancelled`).
   * Saat pesanan ditandai selesai (`confirmed` → `completed`), **stok buku dikurangi** sesuai jumlah pesanan.
   * Pembeli hanya dapat membatalkan pesanan saat status masih `pending`.
4. **Permintaan Buku:** Jika judul belum tersedia, pembeli memasang *book request*. Penjual dapat langsung menekan tombol pemenuhan yang membuka form tambah buku dengan judul dan penulis terisi otomatis. Pemilik *request* yang menandai statusnya menjadi `fulfilled`.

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
│       └── user/
│           └── index.blade.php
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

2. **Siapkan file konfigurasi lingkungan**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   *(Di Windows PowerShell/CMD, gunakan `copy .env.example .env` jika `cp` tidak tersedia).*

3. **Konfigurasi database**

   * Buat database baru di MySQL (misalnya `lembar_kedua`).
   * Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di file `.env`.

4. **Jalankan migrasi tabel & seeder data awal**

   ```bash
   php artisan migrate
   php artisan db:seed 
   ```

5. **Hubungkan storage publik (opsional / bila perlu)**

   ```bash
   php artisan storage:link
   ```


6. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Buka URL yang tampil di terminal (umumnya `http://127.0.0.1:8000`).

## 10. Tim Pengembang

* **Cecilia Euginia** — 2802412276
* **Cindy Soputri** — 2802420510
* **David** — 2802438432