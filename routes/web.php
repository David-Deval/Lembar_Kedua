<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\OrderController;

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        Session::put('locale', $locale);
    }
    return back();
})->name('locale.switch');

Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/book/{id}', [BookController::class, 'show'])->name('book.show');
Route::get('/about', function () {
    return view('book.about');
})->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginProcess'])
        ->middleware('throttle:6,1')
        ->name('login.process');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerProcess'])
        ->middleware('throttle:6,1')
        ->name('register.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:penjual,admin'])->group(function () {
    Route::get('/manage/books', [BookController::class, 'manage'])->name('book.manage');
    Route::get('/manage/books/create', [BookController::class, 'create'])->name('book.create');
    Route::post('/manage/books/process', [BookController::class, 'process'])->name('book.process');
    Route::get('/manage/books/{id}/edit', [BookController::class, 'edit'])->name('book.edit');
    Route::put('/manage/books/{id}', [BookController::class, 'update'])->name('book.update');
    Route::delete('/manage/books/{id}', [BookController::class, 'delete'])->name('book.delete');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/manage/categories', [CategoryController::class, 'index'])->name('category.index');
    Route::post('/manage/categories/process', [CategoryController::class, 'process'])->name('category.process');
    Route::put('/manage/categories/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/manage/categories/{id}', [CategoryController::class, 'delete'])->name('category.delete');
    Route::get('/manage/users', [UserController::class, 'index'])->name('user.index');
    Route::post('/manage/users/process', [UserController::class, 'process'])->name('user.process');
    Route::put('/manage/users/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/manage/users/{id}', [UserController::class, 'delete'])->name('user.delete');
});

Route::middleware(['auth', 'role:pembeli,penjual'])->group(function () {
    Route::get('/requests', [BookRequestController::class, 'index'])->name('request.index');
    Route::post('/requests/process', [BookRequestController::class, 'process'])->name('request.process');
    Route::put('/requests/{id}', [BookRequestController::class, 'update'])->name('request.update');
    Route::delete('/requests/{id}', [BookRequestController::class, 'delete'])->name('request.delete');
});

Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/orders/checkout/{book}', [OrderController::class, 'checkout'])->name('order.checkout');
    Route::post('/orders/process/{book}', [OrderController::class, 'process'])->name('order.process');
});
Route::middleware(['auth', 'role:pembeli,penjual'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'status'])->name('order.status');
});