<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BorrowController as AdminBorrowController;
use App\Http\Controllers\User\BorrowController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::get('/', [HomeController::class, 'index'])->name('home');

Auth::routes();

/**
 * 🔥 SEED USER + ADMIN (HANYA SEKALI)
 */
Route::get('/seed-user', function () {
    User::create([
        'name' => 'User',
        'email' => 'user@gmail.com',
        'password' => Hash::make('123456'),
        'role' => 'user'
    ]);

    User::create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('123456'),
        'role' => 'admin'
    ]);

    return 'User & Admin berhasil ditambahkan';
});

/**
 * 🔐 AREA USER
 */
Route::middleware(['auth'])->group(function () {

    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

    Route::post('/books/{book}/borrow', [BorrowController::class, 'store'])->name('books.borrow');
    Route::post('/books/{book}/return', [BorrowController::class, 'return'])->name('books.return');

    Route::get('/my-borrows', [BorrowController::class, 'index'])->name('user.borrows.index');
});

/**
 * 🔥 ADMIN ONLY
 */
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // 📚 CRUD BOOKS (RESOURCE)
        Route::resource('books', AdminBookController::class);

        // 🗑️ TAMBAHAN: DELETE EXPLICIT (BIAR AMAN)
        Route::delete('/books/{book}', [AdminBookController::class, 'destroy'])
            ->name('books.destroy');

        // 📊 PEMINJAMAN
        Route::get('/borrows', [AdminBorrowController::class, 'index'])
            ->name('borrows.index');
    });

/**
 * 🔍 DEBUG (HAPUS NANTI)
 */
Route::get('/debug-borrow', function () {
    return \App\Models\Borrow::count();
});