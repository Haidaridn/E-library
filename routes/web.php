<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('home');


// middleware guest ---------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'actionregister'])->name('auth.actionregister');
    Route::post('/login', [AuthController::class, 'actionlogin'])->name('auth.actionlogin');

//Route Auth
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/register', [AuthController::class, 'actionregister'])->name('auth.actionregister');
Route::post('/login', [AuthController::class, 'actionlogin'])->name('auth.actionlogin');
//End Route Auth
});

// middleware auth ---------------------
Route::middleware('auth')->group(function () {

// Dashboard routes
Route::get('/logout', [AuthController::class, 'actionlogout'])->name('auth.actionlogout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('auth.dashboard');

// Genres routes
Route::get('/genre', [GenresController::class, 'index'])->name('genre.index');
Route::get('/genre/create', [GenresController::class, 'create'])->name('genre.create');
Route::post('/genre/store', [GenresController::class, 'store'])->name('genre.store');
Route::get('/genre/edit/{id}', [GenresController::class, 'edit'])->name('genre.edit');
Route::put('/genre/edit/{id}', [GenresController::class, 'update'])->name('genre.update');
Route::delete('/genre/delete/{id}', [GenresController::class, 'destroy'])->name('genre.destroy');

// Authors routes
Route::get('/author', [AuthorsController::class, 'index'])->name('authors.index');
Route::get('/author/create', [AuthorsController::class, 'create'])->name('authors.create');
Route::post('/author/create',[AuthorsController::class, 'store'])->name('authors.store');
Route::get('/author/show/{id}', [AuthorsController::class, 'show'])->name('authors.show');
Route::delete('/author/delete/{id}', [AuthorsController::class, 'destroy'])->name('authors.destroy');
Route::get('/author/edit/{id}', [AuthorsController::class, 'edit'])->name('authors.edit');
Route::put('/author/update/{id}', [AuthorsController::class, 'update'])->name('authors.update');

// Books routes
Route::get('/books', [BooksController::class, 'index'])->name('books.index');
Route::get('/books/create', [BooksController::class, 'create'])->name('books.create');
Route::post('/books/create', [BooksController::class, 'store'])->name('books.store');
Route::get('/books/detail/{id}', [BooksController::class, 'detail'])->name('books.detail');
Route::get('/books/detailuser/{id}', [BooksController::class, 'detailuser'])->name('books.detailuser');
Route::delete('/books/delete/{id}', [BooksController::class, 'destroy'])->name('books.delete');
Route::get('/books/edit/{id}', [BooksController::class, 'edit'])->name('books.edit');
Route::put('/books/update/{id}', [BooksController::class, 'update'])->name('books.update');

});