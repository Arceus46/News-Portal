<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AuthController;


Route::get('/',      [NewsController::class, 'wlee'])->name('home');
Route::get('/login',     [AuthController::class, 'loginForm'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
Route::get('/register',  [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/search', [NewsController::class, 'search'])->name('news.search');
    Route::get('/category/{id}', [NewsController::class, 'byCategory'])->name('news.category');
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::post('/news/upload-gambar', [NewsController::class, 'uploadGambar'])->name('news.upload-gambar');
    Route::get('/news/create',        [NewsController::class, 'create'])->name('news.create');
    Route::post('/news/store',        [NewsController::class, 'store'])->name('news.store');
    Route::get('/news/edit/{id}',     [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/update/{id}',   [NewsController::class, 'update'])->name('news.update');
    Route::delete('/news/delete/{id}',[NewsController::class, 'destroy'])->name('news.destroy');
    Route::middleware('admin')->group(function () {
        Route::resource('categories', CategoryController::class);
    });
});