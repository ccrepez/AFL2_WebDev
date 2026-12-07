<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FlavorController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [AboutController::class, 'index'])->name('about');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

// Login dan register, untuk admin maupun user biasa
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman admin, hanya untuk akun admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');

    // Kelola rasa produk
    Route::get('/admin/rasa', [FlavorController::class, 'index'])->name('flavors.index');
    Route::get('/admin/rasa/tambah', [FlavorController::class, 'create'])->name('flavors.create');
    Route::post('/admin/rasa', [FlavorController::class, 'store'])->name('flavors.store');
    Route::get('/admin/rasa/{flavor}/edit', [FlavorController::class, 'edit'])->name('flavors.edit');
    Route::put('/admin/rasa/{flavor}', [FlavorController::class, 'update'])->name('flavors.update');
    Route::delete('/admin/rasa/{flavor}', [FlavorController::class, 'destroy'])->name('flavors.destroy');

    // Kelola galeri (Marsha) ditaruh di sini juga
    Route::get('/admin/galeri', [GalleryController::class, 'manage'])->name('galleries.index');
    Route::get('/admin/galeri/tambah', [GalleryController::class, 'create'])->name('galleries.create');
    Route::post('/admin/galeri', [GalleryController::class, 'store'])->name('galleries.store');
    Route::get('/admin/galeri/{gallery}/edit', [GalleryController::class, 'edit'])->name('galleries.edit');
    Route::put('/admin/galeri/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
    Route::delete('/admin/galeri/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');
});
