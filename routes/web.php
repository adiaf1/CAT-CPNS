<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboardController;
use App\Http\Controllers\Peserta\ExamController as PesertaExamController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Autentikasi
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin
Route::prefix('admin')
    ->middleware(['auth', 'single.session', 'role:admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Modul Kategori (CRUD, tabel + modal satu halaman)
        Route::resource('categories', CategoryController::class)
            ->except(['show', 'create', 'edit']);

        // Modul Bank Soal
        Route::resource('questions', QuestionController::class)
            ->except(['show']);

        // Modul Paket Ujian + Komposisi
        Route::post('exams/generate-pin', [ExamController::class, 'generatePin'])
            ->name('exams.generate-pin');
        Route::resource('exams', ExamController::class)
            ->except(['show']);
    });

// Peserta
Route::prefix('peserta')
    ->middleware(['auth', 'single.session', 'role:peserta'])
    ->name('peserta.')
    ->group(function (): void {
        Route::get('/dashboard', [PesertaDashboardController::class, 'index'])->name('dashboard');

        // Halaman mengerjakan soal paket ujian (1 soal per halaman + auto-save + navigasi status)
        Route::get('exams/{exam}', [PesertaExamController::class, 'show'])->name('exams.show');
        Route::get('exams/{exam}/questions/{question}', [PesertaExamController::class, 'question'])
            ->name('exams.question')
            ->whereNumber('question');
        Route::post('exams/{exam}/answer', [PesertaExamController::class, 'saveAnswer'])->name('exams.answer');
        Route::post('exams/{exam}/submit', [PesertaExamController::class, 'submit'])->name('exams.submit');
    });
