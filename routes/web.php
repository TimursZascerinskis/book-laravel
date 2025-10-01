<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/books', [BookController::class, 'index']);
// Route::get('/books/create', function () {
//     return view('create');
// });
Route::get('/books/create', [BookController::class. 'create']);