<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ConsultationController; 
use App\Http\Controllers\AdminConsultationController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminSubmissionController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\SearchController;

// Ubah rute menjadi seperti ini
Route::get('/', [HomeController::class, 'index']);

Route::get('/buku', [BookController::class, 'index'])->name('books.public.index');
Route::get('/buku/{slug}', [BookController::class, 'show'])->name('books.public.show');

Route::get('/baca/{slug}', [HomeController::class, 'show'])->name('article.show');

// Grup Rute Admin
Route::prefix('admin')->group(function () {
    // Rute Login (Bisa diakses tanpa login)
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Rute yang Dilindungi (Hanya bisa diakses jika sudah login)
    Route::middleware('auth')->group(function () {
                // Ubah baris ini
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        
        // Jangan lupa tambahkan import di paling atas file:
        // use App\Http\Controllers\AdminDashboardController;

        Route::resource('consultations', AdminConsultationController::class)->only(['index', 'edit', 'update', 'destroy']);
    });

    Route::get('/settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');
        

    Route::resource('articles', AdminArticleController::class);

    Route::resource('books', AdminBookController::class);

    // TAMBAHKAN BARIS INI
    Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions.index');
    Route::post('/submissions/{id}/approve', [AdminSubmissionController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{id}/reject', [AdminSubmissionController::class, 'reject'])->name('submissions.reject');
    Route::delete('/submissions/{id}', [AdminSubmissionController::class, 'destroy'])->name('submissions.destroy');
});


// Rute Publik
Route::get('/konsultasi-hukum', [ConsultationController::class, 'index'])->name('consultation.index');
Route::post('/konsultasi-hukum', [ConsultationController::class, 'store'])->name('consultation.store');

Route::get('/kirim-karya', [SubmissionController::class, 'create'])->name('submission.create');
Route::post('/kirim-karya', [SubmissionController::class, 'store'])->name('submission.store');

// Rute Kategori Dinamis (Berita, Artikel, Puisi, dll)
Route::get('/kategori/{section}', [HomeController::class, 'category'])->name('category.show');

// Rute Halaman Tentang LapAs
Route::get('/tentang', [HomeController::class, 'about'])->name('about');

// Rute untuk Galeri Seni Lukis
Route::get('/seni-lukis', [HomeController::class, 'seniLukis'])->name('seni-lukis.index');

// Rute untuk halaman Salam Kenal
Route::get('/salam-kenal', [HomeController::class, 'salamKenal'])->name('salam-kenal.index');


// Rute API untuk data pencarian
Route::get('/search-data', [SearchController::class, 'index'])->name('search.data');

Route::get('/puisi', [HomeController::class, 'puisi'])->name('puisi.index');