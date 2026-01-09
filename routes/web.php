<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('admins')->as('admins.')->group(function () {
    Route::get('/home', [App\Http\Controllers\Admin\HomeController::class, 'dashboard'])->name('home');
    Route::resource('fruits', App\Http\Controllers\Admin\FruitController::class);
    Route::resource('att', App\Http\Controllers\Admin\AttController::class);
});
