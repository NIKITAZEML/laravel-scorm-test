<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LessonController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', fn () => redirect('/lesson'));
    Route::get('/lesson', [LessonController::class, 'show'])->name('lesson');
    Route::post('/scorm/upload', [LessonController::class, 'upload'])->name('scorm.upload');
    Route::get('/scorm/{uuid}/launch', [LessonController::class, 'launch'])->name('scorm.launch');
    Route::post('/scorm/{uuid}/progress', [LessonController::class, 'progress'])->name('scorm.progress');
    Route::get('/scorm-content/{scorm}/{path}', [LessonController::class, 'content'])->where('path', '.*')->name('scorm.content');
});
