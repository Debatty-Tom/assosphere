<?php

use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

Route::get('/login', function () {
    return redirect('/' . config("hiker.prefix"));
})->name('login');

Route::get('/register', [RegisterController::class, 'show'])
    ->name('register.show');

Route::post('/register/post', [RegisterController::class, 'store'])
    ->name('register.post');

Route::post('/register/new', [RegisterController::class, 'new'])
    ->name('register.new');
