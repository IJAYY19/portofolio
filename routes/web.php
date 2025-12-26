<?php

use Illuminate\Support\Facades\Route;

// Import semua Controller yang kita butuhkan
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MessageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC ROUTES (Bisa diakses siapa saja)
// ==========================================

// Halaman Utama (Landing Page)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Detail Project
Route::get('/project/{id}', [HomeController::class, 'showProject'])->name('project.show');

// ===> [BARU] Route Like Project (AJAX) <===
Route::post('/project/{id}/like', [HomeController::class, 'toggleLike'])->name('project.like');

// Halaman Blog
Route::get('/blog', [HomeController::class, 'blog'])->name('blog.index');
Route::get('/blog/{id}', [HomeController::class, 'showBlog'])->name('blog.show');

// Kirim Pesan (Contact Form)
Route::post('/contact', [HomeController::class, 'storeMessage'])->name('contact.store');
// Route Kirim Komentar
Route::post('/blog/{id}/comment', [HomeController::class, 'storeComment'])->name('blog.comment.store');

// Route Live Search
Route::get('/search', [HomeController::class, 'search'])->name('search');


// ==========================================
// 2. AUTHENTICATION ROUTES
// ==========================================

// Group 'guest': Hanya bisa diakses jika BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logout (Hanya bisa akses jika sudah login)
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');


// ==========================================
// 3. ADMIN ROUTES (Hanya untuk Owner)
// ==========================================

// Group 'auth': Hanya bisa diakses jika SUDAH login
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Portofolio
    Route::resource('portfolios', PortfolioController::class);

    // CRUD Blog
    Route::resource('blogs', BlogController::class);

    // CRUD Kategori
    Route::resource('categories', CategoryController::class);

    // Manajemen Pesan Masuk
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');

    // Update Status Availability
    Route::post('/settings/update-status', [DashboardController::class, 'updateStatus'])->name('settings.updateStatus');

    Route::get('/comments', [App\Http\Controllers\Admin\CommentController::class, 'index'])->name('comments.index');
    Route::patch('/comments/{id}/approve', [App\Http\Controllers\Admin\CommentController::class, 'approve'])->name('comments.approve');
    Route::delete('/comments/{id}', [App\Http\Controllers\Admin\CommentController::class, 'destroy'])->name('comments.destroy');

    // CRUD Skills
    Route::resource('skills', App\Http\Controllers\Admin\SkillController::class);

    Route::post('/settings/update-wa', [DashboardController::class, 'updateWhatsApp'])->name('settings.updateWhatsApp');
    Route::post('/settings/update-hero', [App\Http\Controllers\Admin\DashboardController::class, 'updateHero'])->name('settings.updateHero');

    Route::get('/activity-logs', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
});
