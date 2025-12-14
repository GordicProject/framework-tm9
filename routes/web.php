<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\JenisHewanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\RasHewanController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KategoriKlinisController;
use App\Http\Controllers\KodeTindakanTerapiController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

// RSHP Routes
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/layanan', [SiteController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [SiteController::class, 'kontak'])->name('kontak');
Route::get('/struktur-organisasi', [SiteController::class, 'strukturOrganisasi'])->name('struktur-organisasi');
Route::get('/login', [SiteController::class, 'login'])->name('login');

// Admin Routes - Master Data
// Jenis Hewan
Route::get('/admin/jenishewan', [JenisHewanController::class, 'index'])->name('jenis-hewan.index');
Route::get('/admin/jenis-hewan/create', [JenisHewanController::class, 'create'])->name('jenis-hewan.create');
Route::post('/admin/jenis-hewan', [JenisHewanController::class, 'store'])->name('jenis-hewan.store');
Route::get('/admin/jenis-hewan/{id}', [JenisHewanController::class, 'show'])->name('jenis-hewan.show');
Route::get('/admin/jenis-hewan/{id}/edit', [JenisHewanController::class, 'edit'])->name('jenis-hewan.edit');
Route::put('/admin/jenis-hewan/{id}', [JenisHewanController::class, 'update'])->name('jenis-hewan.update');
Route::delete('/admin/jenis-hewan/{id}', [JenisHewanController::class, 'destroy'])->name('jenis-hewan.destroy');

// Pemilik
Route::get('/admin/pemilik', [PemilikController::class, 'index'])->name('pemilik.index');
Route::get('/admin/pemilik/create', [PemilikController::class, 'create'])->name('pemilik.create');
Route::post('/admin/pemilik', [PemilikController::class, 'store'])->name('pemilik.store');
Route::get('/admin/pemilik/{id}', [PemilikController::class, 'show'])->name('pemilik.show');
Route::get('/admin/pemilik/{id}/edit', [PemilikController::class, 'edit'])->name('pemilik.edit');
Route::put('/admin/pemilik/{id}', [PemilikController::class, 'update'])->name('pemilik.update');
Route::delete('/admin/pemilik/{id}', [PemilikController::class, 'destroy'])->name('pemilik.destroy');

// Ras Hewan
Route::get('/admin/rashewan', [RasHewanController::class, 'index'])->name('ras-hewan.index');
Route::get('/admin/ras-hewan/create', [RasHewanController::class, 'create'])->name('ras-hewan.create');
Route::post('/admin/ras-hewan', [RasHewanController::class, 'store'])->name('ras-hewan.store');
Route::get('/admin/ras-hewan/{id}', [RasHewanController::class, 'show'])->name('ras-hewan.show');
Route::get('/admin/ras-hewan/{id}/edit', [RasHewanController::class, 'edit'])->name('ras-hewan.edit');
Route::put('/admin/ras-hewan/{id}', [RasHewanController::class, 'update'])->name('ras-hewan.update');
Route::delete('/admin/ras-hewan/{id}', [RasHewanController::class, 'destroy'])->name('ras-hewan.destroy');

// Pet (Hewan Peliharaan)
Route::get('/admin/pet', [PetController::class, 'index'])->name('pet.index');
Route::get('/admin/pet/create', [PetController::class, 'create'])->name('pet.create');
Route::post('/admin/pet', [PetController::class, 'store'])->name('pet.store');
Route::get('/admin/pet/{id}', [PetController::class, 'show'])->name('pet.show');
Route::get('/admin/pet/{id}/edit', [PetController::class, 'edit'])->name('pet.edit');
Route::put('/admin/pet/{id}', [PetController::class, 'update'])->name('pet.update');
Route::delete('/admin/pet/{id}', [PetController::class, 'destroy'])->name('pet.destroy');

// Kategori
Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/admin/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('kategori.store');
Route::get('/admin/kategori/{id}', [KategoriController::class, 'show'])->name('kategori.show');
Route::get('/admin/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
Route::put('/admin/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

// Kategori Klinis
Route::get('/admin/kategoriklinis', [KategoriKlinisController::class, 'index'])->name('kategori-klinis.index');
Route::get('/admin/kategori-klinis/create', [KategoriKlinisController::class, 'create'])->name('kategori-klinis.create');
Route::post('/admin/kategori-klinis', [KategoriKlinisController::class, 'store'])->name('kategori-klinis.store');
Route::get('/admin/kategori-klinis/{id}', [KategoriKlinisController::class, 'show'])->name('kategori-klinis.show');
Route::get('/admin/kategori-klinis/{id}/edit', [KategoriKlinisController::class, 'edit'])->name('kategori-klinis.edit');
Route::put('/admin/kategori-klinis/{id}', [KategoriKlinisController::class, 'update'])->name('kategori-klinis.update');
Route::delete('/admin/kategori-klinis/{id}', [KategoriKlinisController::class, 'destroy'])->name('kategori-klinis.destroy');

// Kode Tindakan Terapi
Route::get('/admin/kodetindakanterapi', [KodeTindakanTerapiController::class, 'index'])->name('kode-tindakan-terapi.index');
Route::get('/admin/kode-tindakan-terapi/create', [KodeTindakanTerapiController::class, 'create'])->name('kode-tindakan-terapi.create');
Route::post('/admin/kode-tindakan-terapi', [KodeTindakanTerapiController::class, 'store'])->name('kode-tindakan-terapi.store');
Route::get('/admin/kode-tindakan-terapi/{id}', [KodeTindakanTerapiController::class, 'show'])->name('kode-tindakan-terapi.show');
Route::get('/admin/kode-tindakan-terapi/{id}/edit', [KodeTindakanTerapiController::class, 'edit'])->name('kode-tindakan-terapi.edit');
Route::put('/admin/kode-tindakan-terapi/{id}', [KodeTindakanTerapiController::class, 'update'])->name('kode-tindakan-terapi.update');
Route::delete('/admin/kode-tindakan-terapi/{id}', [KodeTindakanTerapiController::class, 'destroy'])->name('kode-tindakan-terapi.destroy');

// Role
Route::get('/admin/role', [RoleController::class, 'index'])->name('role.index');
Route::get('/admin/role/create', [RoleController::class, 'create'])->name('role.create');
Route::post('/admin/role', [RoleController::class, 'store'])->name('role.store');
Route::get('/admin/role/{id}', [RoleController::class, 'show'])->name('role.show');
Route::get('/admin/role/{id}/edit', [RoleController::class, 'edit'])->name('role.edit');
Route::put('/admin/role/{id}', [RoleController::class, 'update'])->name('role.update');
Route::delete('/admin/role/{id}', [RoleController::class, 'destroy'])->name('role.destroy');

// User
Route::get('/admin/user', [UserController::class, 'index'])->name('user.index');
Route::get('/admin/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/admin/user', [UserController::class, 'store'])->name('user.store');
Route::get('/admin/user/{id}', [UserController::class, 'show'])->name('user.show');
Route::get('/admin/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/admin/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/admin/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');


// Cek koneksi database
Route::get('/cek-koneksi', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        return "Koneksi ke database <strong>{$dbName}</strong> berhasil!";
    } catch (\Exception $e) {
        return "Gagal koneksi ke database: " . $e->getMessage();
    }
});

