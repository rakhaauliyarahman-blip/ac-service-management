<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// ====================================================
//  1️⃣  LANDING PAGE (TAMPILAN AWAL)
// ====================================================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ====================================================
//  2️⃣  DASHBOARD UMUM (DEFAULT REDIRECT)
// ====================================================
Route::middleware(['auth'])->get('/dashboard', function () {
    $role = auth()->user()->role;

    // Redirect otomatis sesuai role
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'teknisi') {
        return redirect()->route('teknisi.dashboard');
    } elseif ($role === 'client') {
        return redirect()->route('client.dashboard');
    } else {
        abort(403, 'Role tidak dikenal.');
    }
})->name('dashboard');

// ====================================================
//  3️⃣  ADMIN ROUTES
// ====================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('livewire.admin.dashboard'))->name('dashboard');
        Route::get('/employees', fn () => 'Halaman Data Karyawan')->name('employees');
        Route::get('/clients', fn () => 'Halaman Data Klien')->name('clients');
        Route::get('/schedules', fn () => 'Halaman Jadwal Maintenance')->name('schedules');
        Route::get('/reports', fn () => 'Halaman Laporan Servis')->name('reports');
    });

// ====================================================
//  4️⃣  TEKNISI ROUTES
// ====================================================
Route::middleware(['auth', 'role:teknisi'])
    ->prefix('teknisi')
    ->name('teknisi.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('livewire.teknisi.dashboard'))->name('dashboard');
        Route::get('/tasks', fn () => 'Halaman Daftar Tugas')->name('tasks');
        Route::get('/reports', fn () => 'Halaman Laporan Servis')->name('reports');
    });

// ====================================================
//  5️⃣  CLIENT ROUTES
// ====================================================
Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('livewire.client.dashboard'))->name('dashboard');
        Route::get('/schedules', fn () => 'Halaman Jadwal Servis')->name('schedules');
        Route::get('/history', fn () => 'Halaman Riwayat Servis')->name('history');
    });

// ====================================================
//  6️⃣  AUTH ROUTES (LOGIN, REGISTER, FORGOT PASSWORD)
// ====================================================
require __DIR__.'/auth.php';
