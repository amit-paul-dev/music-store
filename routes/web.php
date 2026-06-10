<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/store', function () {
    return view('Store.Store');
})->name('store');
Route::view('store/register', 'auth.register')->name('register');
Route::post('store/register',[AuthController::class,'register']);
Route::post('store/login',[AuthController::class,'login']);
Route::view('store/login', 'auth.login')->name('login');