<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute Publik (Tanpa perlu login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::get('/gooey-demo', function () {
    return view('gooey-demo');
})->name('gooey-demo');

// Produk Publik
Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('products.show');

// Artikel Publik
Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('artikel.show');

use App\Http\Controllers\AccountController;

// Rute Dashboard & Akun Pengguna (Profil, Riwayat Chat, Konsultasi)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('account.profile');
    })->name('dashboard');

    // Alias default Breeze /profile
    Route::get('/profile', function () {
        return redirect()->route('account.profile');
    })->name('profile.edit');

    // Akun Pengguna Group
    Route::prefix('akun')->name('account.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('account.profile');
        });

        // 1. Profil Saya
        Route::get('/profil', [AccountController::class, 'profile'])->name('profile');
        Route::post('/profil', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profil/password', [AccountController::class, 'updatePassword'])->name('password.update');
        Route::delete('/profil/avatar', [AccountController::class, 'deleteAvatar'])->name('avatar.delete');

        // 2. Riwayat Chat
        Route::get('/riwayat-chat', [AccountController::class, 'chatHistory'])->name('chat-history');
        Route::get('/riwayat-chat/{token}', [AccountController::class, 'chatDetail'])->name('chat-detail');

        // 3. Konsultasi
        Route::get('/konsultasi', [AccountController::class, 'consultations'])->name('consultations');
        Route::post('/konsultasi', [AccountController::class, 'storeConsultation'])->name('consultations.store');
        Route::delete('/konsultasi/{consultation}', [AccountController::class, 'cancelConsultation'])->name('consultations.cancel');
    });
});

use App\Http\Controllers\ChatController;

// Rute Live Chat (API-like tapi di web middleware agar bisa akses session)
Route::prefix('chat')->group(function () {
    Route::post('/start', [ChatController::class, 'startSession'])->name('chat.start');
    Route::get('/{token}/messages', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/{token}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/{token}/close', [ChatController::class, 'closeSession'])->name('chat.close');
});

// Rute Admin Dashboard
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Kategori
    Route::resource('kategori', \App\Http\Controllers\Admin\CategoryController::class)
        ->parameters(['kategori' => 'kategori']); // biar route parameter-nya konsisten dengan controller
        
    // Manajemen Produk
    Route::resource('produk', \App\Http\Controllers\Admin\ProductController::class)
        ->parameters(['produk' => 'produk']);
        
    // Manajemen Artikel
    Route::resource('artikel', \App\Http\Controllers\Admin\ArticleController::class)
        ->parameters(['artikel' => 'artikel']);
        
    // Manajemen Testimoni
    Route::get('/testimoni', [\App\Http\Controllers\Admin\TestimonialController::class, 'index'])->name('testimoni.index');
    Route::post('/testimoni/{testimoni}/approve', [\App\Http\Controllers\Admin\TestimonialController::class, 'approve'])->name('testimoni.approve');
    Route::delete('/testimoni/{testimoni}', [\App\Http\Controllers\Admin\TestimonialController::class, 'destroy'])->name('testimoni.destroy');

    // Manajemen Pengguna
    Route::get('/pengguna', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('pengguna.index');
    Route::post('/pengguna/{pengguna}/toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('pengguna.toggle');
    Route::delete('/pengguna/{pengguna}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('pengguna.destroy');

    // Pengaturan Sistem
    Route::get('/pengaturan', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('pengaturan.update');
    Route::post('/pengaturan/avatar', [\App\Http\Controllers\Admin\SettingController::class, 'updateAvatar'])->name('pengaturan.avatar');
    Route::delete('/pengaturan/avatar', [\App\Http\Controllers\Admin\SettingController::class, 'deleteAvatar'])->name('pengaturan.avatar.delete');

    // Laporan & Analitik
    Route::get('/laporan', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('laporan.index');

    // Monitoring Live Chat
    Route::get('/chat', [\App\Http\Controllers\Admin\ChatController::class, 'index'])->name('chat.index');
    // JSON endpoints untuk polling (harus di atas route {chat} wildcard)
    Route::get('/chat/api/recent', [\App\Http\Controllers\Admin\ChatController::class, 'recentSessions'])->name('chat.recent');
    Route::get('/chat/api/list', [\App\Http\Controllers\Admin\ChatController::class, 'listSessions'])->name('chat.list');
    Route::get('/chat/{chat}', [\App\Http\Controllers\Admin\ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{chat}/reply', [\App\Http\Controllers\Admin\ChatController::class, 'reply'])->name('chat.reply');
    Route::post('/chat/{chat}/close', [\App\Http\Controllers\Admin\ChatController::class, 'closeSession'])->name('chat.close');
    Route::delete('/chat/{chat}', [\App\Http\Controllers\Admin\ChatController::class, 'destroy'])->name('chat.destroy');
});

require __DIR__.'/auth.php';


