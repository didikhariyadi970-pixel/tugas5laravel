<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua endpoint API untuk Bookstore didefinisikan di sini.
| Semua route otomatis diprefix dengan "/api".
|--------------------------------------------------------------------------
*/

// Default bawaan Laravel (hanya kalau pakai auth:sanctum)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Welcome endpoint (cek API jalan)
Route::get('/', function () {
    return response()->json([
        'message'   => '📚 Welcome to Bookstore API 🚀',
        'endpoints' => [
            'books'   => url('/api/books'),
            'authors' => url('/api/authors'),
            'genres'  => url('/api/genres'),
        ],
    ]);
});

// Route API untuk Books (CRUD lengkap)
Route::apiResource('books', BookController::class);

// Route API untuk Authors (CRUD lengkap)
Route::apiResource('authors', AuthorController::class);

// ✅ Route API untuk Genres (CRUD lengkap)
Route::apiResource('genres', GenreController::class);
