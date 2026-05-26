<?php


use App\Http\Controllers\UserController;
use App\Models\Adress;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/phone/{phone}', [UserController::class, 'showPhone'])->name('users.showPhone');
Route::get('/users/adress/{adress}', [UserController::class, 'showAdress'])->name('users.showAdress');
