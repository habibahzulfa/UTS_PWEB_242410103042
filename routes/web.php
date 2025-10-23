<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'login'])->name('login');

Route::post('/login', [PageController::class, 'processLogin'])->name('processLogin');

Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');


Route::get('/katalog', [PageController::class, 'pengelolaan'])->name('pengelolaan');

Route::get('/profile', [PageController::class, 'profile'])->name('profile');

Route::get('/howtoorder', [PageController::class, 'howtoorder'])->name('howtoorder');

Route::get('/logout', function () {
    return redirect()->route('login');
})->name('logout');
