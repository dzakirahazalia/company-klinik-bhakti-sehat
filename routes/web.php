<?php

use Illuminate\Support\Facades\Route;

use App\Models\Artikel;
use App\Models\ProfileKlinik;

use App\Http\Controllers\PelayananController;
use App\Http\Controllers\AdminPelayananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AdminProfileController;


// =============================================
// HALAMAN WEBSITE COMPANY PROFILE
// =============================================

// HOME
Route::get('/', function () {
    return view('home');
})->name('home');


// PROFILE KLINIK
Route::get('/profile', function () {

    $profil = ProfileKlinik::firstOrCreate(
        [],
        ProfileKlinik::defaultAttributes()
    );

    return view('profile', compact('profil'));

})->name('profile');


// ABOUT
Route::get('/about', function () {
    return view('about');
})->name('about');


// =============================================
// PELAYANAN PUBLIK
// =============================================

// Menampilkan daftar pelayanan
Route::get('/pelayanan', [PelayananController::class, 'index'])
    ->name('pelayanan.index');

// Menampilkan detail pelayanan
Route::get('/pelayanan/{id}', [PelayananController::class, 'show'])
    ->name('pelayanan.show');


// =============================================
// ARTIKEL PUBLIK
// =============================================

Route::get('/artikel', function () {

    $artikels = Artikel::latest()->get();

    return view('artikel.index', compact('artikels'));

})->name('artikel.index');


// =============================================
// LOGIN ADMIN
// =============================================

// Halaman login
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

// Proses login
Route::post('/admin/login', [LoginController::class, 'login'])
    ->name('admin.login');


// =============================================
// BACKEND ADMIN
// =============================================

Route::middleware(['admin'])->prefix('admin')->group(function () {


    // =========================================
    // DASHBOARD
    // =========================================

    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');


    // =========================================
    // CRUD PELAYANAN
    // =========================================

    // PDF (diletakkan sebelum route edit)
    Route::get('/pelayanan/cetak/pdf', [
        AdminPelayananController::class,
        'cetakPdf'
    ])->name('admin.pelayanan.pdf');

    // Menampilkan seluruh pelayanan
    Route::get('/pelayanan', [
        AdminPelayananController::class,
        'index'
    ])->name('admin.pelayanan.index');

    // Form tambah
    Route::get('/pelayanan/create', [
        AdminPelayananController::class,
        'create'
    ])->name('admin.pelayanan.create');

    // Menyimpan pelayanan
    Route::post('/pelayanan', [
        AdminPelayananController::class,
        'store'
    ])->name('admin.pelayanan.store');

    // Form edit
    Route::get('/pelayanan/{id}/edit', [
        AdminPelayananController::class,
        'edit'
    ])->name('admin.pelayanan.edit');

    // Memperbarui pelayanan
    Route::put('/pelayanan/{id}', [
        AdminPelayananController::class,
        'update'
    ])->name('admin.pelayanan.update');

    // Menghapus pelayanan
    Route::delete('/pelayanan/{id}', [
        AdminPelayananController::class,
        'destroy'
    ])->name('admin.pelayanan.destroy');


    // =========================================
    // CRUD ARTIKEL / BERITA
    // =========================================

    Route::resource('artikels', ArtikelController::class)
        ->except(['show'])
        ->names('admin.artikels');


    // =========================================
    // PROFIL KLINIK
    // =========================================

    // Form edit profil
    Route::get('/profil', [
        AdminProfileController::class,
        'edit'
    ])->name('admin.profil.edit');

    // Simpan perubahan profil
    Route::put('/profil', [
        AdminProfileController::class,
        'update'
    ])->name('admin.profil.update');


    // =========================================
    // LOGOUT
    // =========================================

    Route::post('/logout', [
        LoginController::class,
        'logout'
    ])->name('admin.logout');

});
