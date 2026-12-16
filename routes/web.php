<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PortalController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/profil', [PortalController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PortalController::class, 'programs'])->name('programs.index');
Route::get('/fasilitas', [PortalController::class, 'facilities'])->name('facilities.index');
Route::get('/berita', [PortalController::class, 'posts'])->name('posts.index');
Route::get('/berita/{post:slug}', [PortalController::class, 'showPost'])->name('posts.show');

// Authentication Routes (No public registration)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Admin & Editor Routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Berita & Pengumuman (Admin & Editor)
        Route::prefix('berita')->name('posts.')->group(function () {
            Route::get('/', [AdminPostController::class, 'index'])->name('index');
            Route::post('/', [AdminPostController::class, 'store'])->name('store');
            Route::get('/{post}/edit', [AdminPostController::class, 'edit'])->name('edit');
            Route::put('/{post}', [AdminPostController::class, 'update'])->name('update');
            Route::delete('/{post}', [AdminPostController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('pengumuman')->name('announcements.')->group(function () {
            Route::get('/', [AdminPostController::class, 'index'])->name('index');
            Route::post('/', [AdminPostController::class, 'store'])->name('store');
            Route::get('/{post}/edit', [AdminPostController::class, 'edit'])->name('edit');
            Route::put('/{post}', [AdminPostController::class, 'update'])->name('update');
            Route::delete('/{post}', [AdminPostController::class, 'destroy'])->name('destroy');
        });

        // Admin-Only Modules
        Route::middleware('role:admin')->group(function () {
            Route::get('/halaman', [PageController::class, 'index'])->name('pages.index');
            Route::get('/halaman/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
            Route::put('/halaman/{page}', [PageController::class, 'update'])->name('pages.update');

            Route::resource('hero-slider', HeroSlideController::class)
                ->names('hero-slides')
                ->parameters(['hero-slider' => 'heroSlide'])
                ->except(['show', 'create']);

            Route::resource('program-studi', StudyProgramController::class)
                ->names('study-programs')
                ->parameters(['program-studi' => 'studyProgram'])
                ->except(['show', 'create']);

            Route::resource('fasilitas', FacilityController::class)
                ->names('facilities')
                ->parameters(['fasilitas' => 'facility'])
                ->except(['show', 'create']);

            Route::resource('testimoni', TestimonialController::class)
                ->names('testimonials')
                ->parameters(['testimoni' => 'testimonial'])
                ->except(['show', 'create']);

            Route::resource('tautan', SiteLinkController::class)
                ->names('site-links')
                ->parameters(['tautan' => 'siteLink'])
                ->except(['show', 'create']);

            Route::resource('pengguna', UserController::class)
                ->names('users')
                ->parameters(['pengguna' => 'user'])
                ->except(['show', 'create']);
        });
    });
