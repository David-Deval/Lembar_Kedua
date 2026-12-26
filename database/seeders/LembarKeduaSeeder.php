<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User as UserModel;
use App\Models\Category as CategoryModel;
use App\Models\Book as BookModel;
use App\Models\BookRequest as BookRequestModel;
use App\Models\Order as OrderModel;

class LembarKeduaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // user
        $admin = UserModel::create([
            'name' => 'Admin Lembar Kedua',
            'email' => 'admin@lembarkedua.com',
            'phone' => '081200000001',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $penjual1 = UserModel::create([
            'name' => 'Cecilia Euginia',
            'email' => 'penjual@lembarkedua.com',
            'phone' => '081200000002',
            'role' => 'penjual',
            'password' => Hash::make('password'),
        ]);

        $penjual2 = UserModel::create([
            'name' => 'David',
            'email' => 'david@lembarkedua.com',
            'phone' => '081200000003',
            'role' => 'penjual',
            'password' => Hash::make('password'),
        ]);

        $pembeli = UserModel::create([
            'name' => 'Cindy Soputri',
            'email' => 'pembeli@lembarkedua.com',
            'phone' => '081200000004',
            'role' => 'pembeli',
            'password' => Hash::make('password'),
        ]);

        // category
        $catKuliah = CategoryModel::create(['name' => 'Buku Kuliah & IT']);

        $catFiksi = CategoryModel::create(['name' => 'Novel & Fiksi']);

        $catSelfDev = CategoryModel::create(['name' => 'Pengembangan Diri']);

        $catBisnis = CategoryModel::create(['name' => 'Bisnis & Ekonomi']);

        // book
        $book1 = BookModel::create([
            'user_id' => $penjual1->id,
            'category_id' => $catKuliah->id,
            'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
            'author' => 'Robert C. Martin',
            'condition' => 'Seperti Baru',
            'book_language' => 'English',
            'price' => 145000,
            'stock' => 2,
            'description' => 'Buku impor full English original, kondisi 95% mulus tanpa lipatan atau coretan stabilo. Cocok untuk mata kuliah Software Engineering.',
        ]);

        BookModel::create([
            'user_id' => $penjual1->id,
            'category_id' => $catFiksi->id,
            'title' => 'Laut Bercerita',
            'author' => 'Leila S. Chudori',
            'condition' => 'Baik',
            'book_language' => 'Indonesia',
            'price' => 55000,
            'stock' => 1,
            'description' => 'Cetakan asli KPG, halaman lengkap dan masih bersih, sedikit menguning wajar di bagian pinggir kertas.',
        ]);

        BookModel::create([
            'user_id' => $penjual2->id,
            'category_id' => $catSelfDev->id,
            'title' => 'Atomic Habits',
            'author' => 'James Clear',
            'condition' => 'Seperti Baru',
            'book_language' => 'English',
            'price' => 110000,
            'stock' => 3,
            'description' => 'Edisi paperback bahasa Inggris, sampul sudah disampul plastik bening rapi.',
        ]);

        BookModel::create([
            'user_id' => $penjual2->id,
            'category_id' => $catBisnis->id,
            'title' => 'The Psychology of Money',
            'author' => 'Morgan Housel',
            'condition' => 'Baik',
            'book_language' => 'Indonesia',
            'price' => 48000,
            'stock' => 2,
            'description' => 'Terjemahan Bahasa Indonesia, kondisi terawat dan siap kirim atau COD area kampus.',
        ]);

        // book request
        BookRequestModel::create([
            'user_id' => $pembeli->id,
            'title' => 'Designing Data-Intensive Applications',
            'author' => 'Martin Kleppmann',
            'notes' => 'Cari edisi English bekas kondisi layak baca, budget sekitar Rp 150.000.',
            'status' => 'open',
        ]);

        // order
        OrderModel::create([
            'user_id' => $pembeli->id,
            'book_id' => $book1->id,
            'quantity' => 1,
            'total_price' => 145000,
            'shipping_address' => 'COD Kampus BINUS Syahdan',
            'status' => 'pending',
        ]);
    }
}
