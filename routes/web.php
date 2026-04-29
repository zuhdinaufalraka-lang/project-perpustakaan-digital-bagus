<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\User\BorrowController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');
Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    
    Route::post('/books/{book}/borrow', [BorrowController::class, 'store'])->name('books.borrow');
    Route::get('/my-borrows', [BorrowController::class, 'index'])->name('user.borrows.index');
    Route::post('/books/{book}/return', [BorrowController::class, 'return'])->name('books.return');
    
    Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('books', AdminBookController::class);
    });
});