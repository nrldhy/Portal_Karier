<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobVacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/lowongan', [JobVacancyController::class, 'index'])->name('jobs.index');
Route::get('/lowongan/{jobVacancy}', [JobVacancyController::class, 'show'])->name('jobs.show');
