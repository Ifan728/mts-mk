<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Middleware\AdminAuth;

// ================= HALAMAN DEPAN =================

// beranda
Route::get('/', [NewsController::class, 'home'])->name('home');

// berita
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

// guru (daftar guru)
Route::get('/guru', [TeacherController::class, 'frontIndex'])->name('guru.index');

// pengumuman (daftar pengumuman aktif)
Route::get('/pengumuman', [AnnouncementController::class, 'frontIndex'])->name('pengumuman.index');

// prestasi
Route::get('/prestasi', [AchievementController::class, 'frontIndex'])->name('prestasi.index');

// PPDB (form pendaftaran)
Route::get('/ppdb', [PublicController::class, 'ppdbForm'])->name('ppdb');
Route::post('/ppdb', [PublicController::class, 'storeRegistration'])->name('ppdb.store');

// Kontak (form pesan)
Route::get('/kontak', [PublicController::class, 'kontakForm'])->name('kontak');
Route::post('/kontak', [PublicController::class, 'storeContact'])->name('kontak.store');


// ================== LOGIN ADMIN (TANPA PROTEKSI) ==================

// form login admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login.form');

// proses login admin
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login');

// proses logout admin
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


// ================== HALAMAN ADMIN (DILINDUNGI MIDDLEWARE) ==================
// Di sini kita pakai class AdminAuth::class, BUKAN 'admin.auth' lagi

Route::prefix('admin')
    ->name('admin.')
    ->middleware(AdminAuth::class)
    ->group(function () {

        // berita
        Route::get('/news', [NewsController::class, 'adminIndex'])->name('news.index');
        Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('/news', [NewsController::class, 'store'])->name('news.store');
        Route::get('/news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{id}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');

        // guru
        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        // siswa
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

        // pengumuman
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // prestasi
        Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::get('/achievements/create', [AchievementController::class, 'create'])->name('achievements.create');
        Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');
        Route::get('/achievements/{id}/edit', [AchievementController::class, 'edit'])->name('achievements.edit');
        Route::put('/achievements/{id}', [AchievementController::class, 'update'])->name('achievements.update');
        Route::delete('/achievements/{id}', [AchievementController::class, 'destroy'])->name('achievements.destroy');

        // PPDB - admin melihat & mengelola pendaftar
        Route::get('/registrations', [PublicController::class, 'adminRegistrations'])->name('registrations.index');
        Route::put('/registrations/{id}', [PublicController::class, 'updateRegistrationStatus'])->name('registrations.updateStatus');
        Route::delete('/registrations/{id}', [PublicController::class, 'destroyRegistration'])->name('registrations.destroy');

        // Pesan kontak - admin melihat & menghapus
        Route::get('/contacts', [PublicController::class, 'adminContacts'])->name('contacts.index');
        Route::delete('/contacts/{id}', [PublicController::class, 'destroyContact'])->name('contacts.destroy');
    });
