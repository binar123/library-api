<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::apiResource('books', BookController::class)
    ->middlewareFor(
        ['store', 'update', 'destroy'],
        ['auth:sanctum']
    );


Route::apiResource('authors', AuthorController::class)
    ->only(['index', 'show']);
