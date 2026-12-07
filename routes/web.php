<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/tentang', 'about')->name('about');

Route::get('/{section}', [SectionController::class, 'index'])
    ->whereIn('section', ['kuliner', 'budaya', 'wisata', 'kerajinan', 'artikel', 'agenda'])
    ->name('section.index');
Route::get('/{section}/{slug}', [SectionController::class, 'show'])
    ->whereIn('section', ['kuliner', 'budaya', 'wisata', 'kerajinan', 'artikel', 'agenda'])
    ->name('section.show');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/data/{resource}', [ResourceController::class, 'index'])->name('resource.index');
        Route::get('/data/{resource}/create', [ResourceController::class, 'create'])->name('resource.create');
        Route::post('/data/{resource}', [ResourceController::class, 'store'])->name('resource.store');
        Route::get('/data/{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resource.edit');
        Route::put('/data/{resource}/{id}', [ResourceController::class, 'update'])->name('resource.update');
        Route::delete('/data/{resource}/{id}', [ResourceController::class, 'destroy'])->name('resource.destroy');
    });
});
