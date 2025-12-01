<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
| Semua route utama aplikasi MTs Miftahul Khair
|
*/

/* ==========================
 * HALAMAN DEPAN (PUBLIC)
 * ========================== */

// BERANDA
Route::get('/', [NewsController::class, 'home'])->name('home');

// BERITA (FRONT)
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

// GURU (FRONT)
Route::get('/guru', [TeacherController::class, 'frontIndex'])->name('guru.index');

// PENGUMUMAN (FRONT)
Route::get('/pengumuman', [AnnouncementController::class, 'frontIndex'])->name('pengumuman.index');

// PRESTASI (FRONT)
Route::get('/prestasi', [PublicController::class, 'achievements'])->name('prestasi.index');

// PPDB (FORM & SUBMIT FRONT)
Route::get('/ppdb', [PublicController::class, 'ppdbForm'])->name('ppdb');
Route::post('/ppdb', [PublicController::class, 'ppdbSubmit'])->name('ppdb.submit');

// KONTAK (FORM & SUBMIT FRONT)
Route::get('/kontak', [PublicController::class, 'contactForm'])->name('kontak');
Route::post('/kontak', [PublicController::class, 'contactSubmit'])->name('kontak.submit');

// HALAMAN DEVELOPER (STATIS)
Route::get('/developer', function () {
    return view('developer');
})->name('developer');


/* ==========================
 * AUTH ADMIN SEDERHANA
 * ========================== */

// FORM LOGIN ADMIN
Route::get('/admin/login', [PublicController::class, 'adminLoginForm'])->name('admin.login.form');

// PROSES LOGIN ADMIN
Route::post('/admin/login', [PublicController::class, 'adminLogin'])->name('admin.login');

// PROSES LOGOUT ADMIN
Route::post('/admin/logout', [PublicController::class, 'adminLogout'])->name('admin.logout');


/* ==========================
 * HALAMAN ADMIN (PAKAI SESSION is_admin)
 * ========================== */

Route::prefix('admin')
    ->name('admin.')
    ->middleware('web')  // cek session is_admin di controller
    ->group(function () {

        /* ---- BERITA (ADMIN) ---- */
        Route::get('/news', [NewsController::class, 'adminIndex'])->name('news.index');
        Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('/news', [NewsController::class, 'store'])->name('news.store');
        Route::get('/news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{id}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');

        /* ---- GURU (ADMIN) ---- */
        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        /* ---- SISWA (ADMIN) ---- */
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

        /* ---- PENGUMUMAN (ADMIN) ---- */
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        /* ---- PRESTASI (ADMIN) ---- */
        Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::get('/achievements/create', [AchievementController::class, 'create'])->name('achievements.create');
        Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');
        Route::get('/achievements/{id}/edit', [AchievementController::class, 'edit'])->name('achievements.edit');
        Route::put('/achievements/{id}', [AchievementController::class, 'update'])->name('achievements.update');
        Route::delete('/achievements/{id}', [AchievementController::class, 'destroy'])->name('achievements.destroy');

        /* ---- DATA PPDB (ADMIN) ---- */
        Route::get('/registrations', [PublicController::class, 'adminRegistrations'])
            ->name('registrations.index');

        Route::put('/registrations/{id}/status', [PublicController::class, 'adminUpdateRegistrationStatus'])
            ->name('registrations.updateStatus');

        Route::delete('/registrations/{id}', [PublicController::class, 'adminDeleteRegistration'])
            ->name('registrations.destroy');

        /* ---- PESAN KONTAK (ADMIN) ---- */
                Route::get('/contacts', [PublicController::class, 'adminContacts'])->name('contacts.index');
Route::delete('/contacts/{id}', [PublicController::class, 'adminDeleteContact'])->name('contacts.destroy');
    });
