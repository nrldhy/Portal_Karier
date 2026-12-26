<?php

use App\Http\Controllers\Admin\AlumniController as AdminAlumniController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\JobVacancyController as AdminJobVacancyController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobVacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/lowongan', [JobVacancyController::class, 'index'])->name('jobs.index');
Route::get('/lowongan/{jobVacancy}', [JobVacancyController::class, 'show'])->name('jobs.show');

Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/lowongan', [AdminJobVacancyController::class, 'index'])->name('jobs.index');
        Route::post('/lowongan', [AdminJobVacancyController::class, 'store'])->name('jobs.store');
        Route::put('/lowongan/{jobVacancy}', [AdminJobVacancyController::class, 'update'])->name('jobs.update');
        Route::delete('/lowongan/{jobVacancy}', [AdminJobVacancyController::class, 'destroy'])->name('jobs.destroy');

        Route::get('/alumni', [AdminAlumniController::class, 'index'])->name('alumni.index');
        Route::post('/alumni', [AdminAlumniController::class, 'store'])->name('alumni.store');
        Route::put('/alumni/{alumnus}', [AdminAlumniController::class, 'update'])->name('alumni.update');
        Route::delete('/alumni/{alumnus}', [AdminAlumniController::class, 'destroy'])->name('alumni.destroy');

        Route::get('/berita', [AdminNewsController::class, 'index'])->name('news.index');
        Route::post('/berita', [AdminNewsController::class, 'store'])->name('news.store');
        Route::put('/berita/{news}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/berita/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');

        Route::get('/pengumuman', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        Route::put('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

        Route::get('/program-studi', [AdminStudyProgramController::class, 'index'])->name('study-programs.index');
        Route::post('/program-studi', [AdminStudyProgramController::class, 'store'])->name('study-programs.store');
        Route::put('/program-studi/{studyProgram}', [AdminStudyProgramController::class, 'update'])->name('study-programs.update');
        Route::delete('/program-studi/{studyProgram}', [AdminStudyProgramController::class, 'destroy'])->name('study-programs.destroy');

        Route::get('/fasilitas', [AdminFacilityController::class, 'index'])->name('facilities.index');
        Route::post('/fasilitas', [AdminFacilityController::class, 'store'])->name('facilities.store');
        Route::put('/fasilitas/{facility}', [AdminFacilityController::class, 'update'])->name('facilities.update');
        Route::delete('/fasilitas/{facility}', [AdminFacilityController::class, 'destroy'])->name('facilities.destroy');

        Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
    });
