<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryService;
use App\Http\Controllers\Api\NewsService;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/categories', [CategoryService::class, 'index']);
Route::get('/categories/{id}', [CategoryService::class, 'show']);
Route::post('/categories', [CategoryService::class, 'store']);
Route::put('/categories/{id}', [CategoryService::class, 'update']);
Route::delete('/categories/{id}', [CategoryService::class, 'destroy']);


Route::get('/news', [NewsService::class, 'index']);
Route::get('/news/{id}', [NewsService::class, 'show']);
Route::post('/news', [NewsService::class, 'store']);
Route::post('/news/{id}', [NewsService::class, 'update']);
Route::delete('/news/{id}', [NewsService::class, 'destroy']);