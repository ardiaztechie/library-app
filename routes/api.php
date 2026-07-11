<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiBookController;
use App\Http\Controllers\ApiBorrowingController;
use App\Http\Controllers\ApiBorrowerController; // Pastikan baris ini ada

// Harus ada baris ini
Route::get('/borrowers', [ApiBorrowerController::class, 'index']);
Route::post('/borrowers', [ApiBorrowerController::class, 'store']);

Route::get('/borrowings', [ApiBorrowingController::class, 'index']);
Route::post('/borrowings', [ApiBorrowingController::class, 'store']);

Route::get('/books', [ApiBookController::class, 'index']);
Route::get('/books/{id}', [ApiBookController::class, 'show']);
Route::post('/books', [ApiBookController::class, 'store']);
Route::put('/books/{id}', [ApiBookController::class, 'update']);
Route::delete('/books/{id}', [ApiBookController::class, 'destroy']);

Route::get('/users', function() {
    return response()->json(['data' => \App\Models\User::all()], 200);
});
