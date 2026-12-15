<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NovelController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\WriterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NovelAdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:10,1');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit')->middleware('throttle:5,1');
    Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('login.demo')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/explore', [NovelController::class, 'index'])->name('explore');
    Route::get('/ranking', [NovelController::class, 'ranking'])->name('ranking');
    Route::get('/novels/{novel:slug}', [NovelController::class, 'show'])->name('novels.show');
    Route::post('/authors/{author}/follow', [NovelController::class, 'toggleFollow'])->name('authors.follow');

    Route::get('/novels/{novel:slug}/read/{chapterNumber?}', [ChapterController::class, 'show'])->name('novels.read');
    Route::post('/novels/{novel:slug}/chapters/{chapter}/comments', [ChapterController::class, 'storeComment'])->name('chapters.comments.store')->middleware('throttle:10,1');
    Route::post('/chapters/{chapter}/appreciate', [ChapterController::class, 'toggleAppreciation'])->name('chapters.appreciate');

    Route::get('/library', [LibraryController::class, 'index'])->name('library');
    Route::post('/library/{novel}/toggle', [LibraryController::class, 'toggle'])->name('library.toggle');

    Route::post('/studio/request-writer', [WriterController::class, 'requestWriter'])->name('studio.request-writer')->middleware('throttle:5,1');
    Route::get('/studio', [WriterController::class, 'create'])->name('studio.create');
    Route::post('/studio/novels', [WriterController::class, 'store'])->name('studio.store')->middleware('throttle:10,1');
    Route::post('/studio/novels/{novel}/chapters', [WriterController::class, 'storeChapter'])->name('studio.chapters.store')->middleware('throttle:10,1');
    Route::post('/studio/novels/{novel}/cover', [WriterController::class, 'updateCover'])->name('studio.novels.cover')->middleware('throttle:10,1');

    Route::get('/settings', [ProfileController::class, 'edit'])->name('settings');
    Route::put('/settings', [ProfileController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [DashboardController::class, 'users'])->name('users');
    Route::post('/users/{user}/role', [DashboardController::class, 'toggleRole'])->name('users.role');
    Route::delete('/users/{user}', [DashboardController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/writer-requests', [DashboardController::class, 'writerRequests'])->name('writer-requests');
    Route::post('/writer-requests/{writerRequest}/approve', [DashboardController::class, 'approve'])->name('writer-requests.approve');
    Route::post('/writer-requests/{writerRequest}/reject', [DashboardController::class, 'reject'])->name('writer-requests.reject');
    Route::get('/comments', [DashboardController::class, 'comments'])->name('comments');
    Route::delete('/comments/{comment}', [DashboardController::class, 'destroyComment'])->name('comments.destroy');

    Route::get('/novels', [NovelAdminController::class, 'index'])->name('novels');
    Route::get('/novels/{novel}/edit', [NovelAdminController::class, 'edit'])->name('novels.edit');
    Route::put('/novels/{novel}', [NovelAdminController::class, 'update'])->name('novels.update');
    Route::delete('/novels/{novel}', [NovelAdminController::class, 'destroy'])->name('novels.destroy');
    Route::get('/chapters/{chapter}/edit', [NovelAdminController::class, 'editChapter'])->name('chapters.edit');
    Route::put('/chapters/{chapter}', [NovelAdminController::class, 'updateChapter'])->name('chapters.update');
    Route::delete('/chapters/{chapter}', [NovelAdminController::class, 'destroyChapter'])->name('chapters.destroy');
});
