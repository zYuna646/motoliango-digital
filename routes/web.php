<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\EducationCategoryController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\InfografisController;
use App\Http\Controllers\Admin\KuesionerController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

// Public Education Routes
Route::prefix('edukasi')->name('edukasi.')->group(function () {
    Route::get('/', [EdukasiController::class, 'publicIndex'])->name('index');
    Route::get('/{edukasi}', [EdukasiController::class, 'publicShow'])->name('show');
});

// Public Video Routes
Route::prefix('video')->name('video.')->group(function () {
    Route::get('/', [VideoController::class, 'index'])->name('index');
    Route::get('/{video}', [VideoController::class, 'show'])->name('show');
});

// Public Infografis Routes
Route::prefix('infografis')->name('infografis.')->group(function () {
    Route::get('/', [InfografisController::class, 'index'])->name('index');
    Route::get('/{infografis}', [InfografisController::class, 'show'])->name('show');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'showPasswordForm'])->name('profile.password');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    
    // Bookmark Routes
    Route::get('/bookmarks', [\App\Http\Controllers\BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/bookmarks/{edukasiId}', [\App\Http\Controllers\BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
});

// Kuesioner Routes
Route::prefix('kuesioner')->name('kuesioner.')->group(function () {
    Route::get('/', [LandingController::class, 'kuesionerIndex'])->name('index');
    Route::get('/{kuesioner}/isi', [KuesionerController::class, 'isiKuesioner'])->name('isi');
    Route::post('/{kuesioner}/hasil', [KuesionerController::class, 'hasilKuesioner'])->name('hasil');
    Route::get('/{kuesioner}/hasil', [KuesionerController::class, 'lihatHasil'])->name('lihat.hasil');
});

// Konsultasi Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('konsultasi', \App\Http\Controllers\KonsultasiController::class);
    Route::post('/konsultasi/{konsultasi}/komentar', [\App\Http\Controllers\KonsultasiController::class, 'storeKomentar'])->name('konsultasi.komentar.store');
    Route::put('/konsultasi/{konsultasi}/close', [\App\Http\Controllers\KonsultasiController::class, 'close'])->name('konsultasi.close');
    Route::put('/konsultasi/{konsultasi}/reopen', [\App\Http\Controllers\KonsultasiController::class, 'reopen'])->name('konsultasi.reopen');
});
// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/menu', [DashboardController::class, 'getMenu'])->name('admin.menu');
    
    // Data Master Routes
    Route::resource('education-categories', EducationCategoryController::class)->names('admin.education-categories');
    Route::resource('edukasi', EdukasiController::class)->names('admin.edukasi');
    Route::resource('video', VideoController::class)->names('admin.video');
    Route::resource('infografis', InfografisController::class)->names('admin.infografis');
    Route::resource('kuesioner', KuesionerController::class)->names('admin.kuesioner');
    
    // Konsultasi Admin Routes
    Route::get('/konsultasi', [\App\Http\Controllers\Admin\KonsultasiController::class, 'index'])->name('admin.konsultasi.index');
    Route::get('/konsultasi/{konsultasi}', [\App\Http\Controllers\Admin\KonsultasiController::class, 'show'])->name('admin.konsultasi.show');
    Route::put('/konsultasi/{konsultasi}/close', [\App\Http\Controllers\Admin\KonsultasiController::class, 'close'])->name('admin.konsultasi.close');
    Route::put('/konsultasi/{konsultasi}/reopen', [\App\Http\Controllers\Admin\KonsultasiController::class, 'reopen'])->name('admin.konsultasi.reopen');
    Route::post('/konsultasi/{konsultasi}/komentar', [\App\Http\Controllers\Admin\KonsultasiController::class, 'storeKomentar'])->name('admin.konsultasi.komentar.store');
    
    // User Management Routes
    Route::prefix('users')->name('admin.users.')->group(function () {
        Route::get('/admin', [UserController::class, 'adminIndex'])->name('admin');
        Route::get('/user', [UserController::class, 'userIndex'])->name('user');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});


