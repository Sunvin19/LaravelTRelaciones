<?php

use App\Http\Controllers\api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users', [UserController::class, 'index'])->name('api.users.index');
Route::get('/users/phone/{phone}', [UserController::class, 'showPhone'])->name('api.users.showPhone');
Route::get('/users/adress/{adress}', [UserController::class, 'showAdress'])->name('api.users.showAdress');
Route::get('/users/poblation/{poblation}', [UserController::class, 'showPoblation'])->name('api.users.showPoblation');