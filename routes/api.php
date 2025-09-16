<?php

use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\RentController;
use Illuminate\Support\Facades\Route;

Route::prefix('/v1')->group(function () {
//    Route::apiResource('authors', AuthorController::class);
    Route::get('authors', [AuthorController::class, 'index']);
    Route::get('authors/view/{id}', [AuthorController::class, 'show']);
    Route::post('authors/create', [AuthorController::class, 'store']);
    Route::put('authors/update/{id}', [AuthorController::class, 'update']);
    Route::delete('authors/delete/{id}', [AuthorController::class, 'destroy']);

//    Route::apiResource('books', BookController::class);
    Route::get('books', [BookController::class, 'index']);
    Route::get('books/view/{id}', [BookController::class, 'show']);
    Route::post('books/create', [BookController::class, 'store']);
    Route::put('books/update/{id}', [BookController::class, 'update']);
    Route::delete('books/delete/{id}', [BookController::class, 'destroy']);
    Route::get('books/statistics', [BookController::class, 'statistics']);


//    Route::apiResource('rent', RentController::class);
    Route::get('rents', [RentController::class, 'index']);
    Route::get('rents/view/{id}', [RentController::class, 'show']);
    Route::post('rents/create', [RentController::class, 'store']);
    Route::put('rents/update/{id}', [RentController::class, 'update']);
    Route::delete('rents/delete/{id}', [RentController::class, 'destroy']);
    Route::post('rents/stop/{id}', [RentController::class, 'returnRent']);
    Route::get('rents/overdue/list', [RentController::class, 'returnNotRent']);
    Route::get('rents/rent/count', [RentController::class, 'currentRentedCount']);
});
