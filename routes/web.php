<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/books', [BookController::class, 'index'])->name('books.index');
        Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

/*
|--------------------------------------------------------------------------
| Admin authentic   ation
|--------------------------------------------------------------------------
*/
        Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    //  Protected admin area — requires an authenticated admin user.
        Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('books', [AdminBookController::class, 'index'])->name('books.index');
        Route::get('books/create', [AdminBookController::class, 'create'])->name('books.create');
        Route::post('books', [AdminBookController::class, 'store'])->name('books.store');
        Route::get('books/{book}/edit', [AdminBookController::class, 'edit'])->name('books.edit');
        Route::put('books/{book}', [AdminBookController::class, 'update'])->name('books.update');
        Route::delete('books/{book}', [AdminBookController::class, 'destroy'])->name('books.destroy');
    });
});
