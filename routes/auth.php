<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\Auth\Login;
use App\Livewire\Pages\Auth\Register;
use App\Livewire\Pages\Auth\ForgotPassword;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Livewire)
|--------------------------------------------------------------------------
| Semua proses login menggunakan komponen Livewire.
| Logout tetap pakai controller default agar aman untuk session.
*/

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::get('/forgot-password', ForgotPassword::class)->name('password.request');


Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');
