<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppleUserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::options('/apple-users', function () { return response('', 200); });
Route::options('/apple-users/{any}', function () { return response('', 200); })->where('any', '.*');

Route::get('/apple-users', [AppleUserController::class, 'index']);
Route::get('/apple-users/{id}', [AppleUserController::class, 'show']);
Route::post('/apple-users', [AppleUserController::class, 'store']);
Route::post('/apple-users/{id}/consume', [AppleUserController::class, 'consume']);
Route::post('/apple-users/bulk', [AppleUserController::class, 'bulkStore']);
Route::delete('/apple-users/{id}', [AppleUserController::class, 'destroy']);
