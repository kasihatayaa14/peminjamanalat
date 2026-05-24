<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| LANDING (HALAMAN AWAL)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {

    if (Auth::attempt([
        'username' => $request->username,
        'password' => $request->password
    ])) {
        return redirect('/dashboard');
    }

    return back()->with('error', 'Login gagal');
});

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('user', UserController::class);
    Route::resource('kategori', KategoriController::class);
    Route::get('/alat', [AlatController::class, 'index']);
    Route::get('/alat/create', [AlatController::class, 'create'])->name('alat.create');
    Route::get('/alat/{id}/edit', [AlatController::class, 'edit'])->name('alat.edit');
    Route::delete('/alat/{id}', [AlatController::class, 'destroy'])->name('alat.destroy');
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('pengembalian', PengembalianController::class);

    Route::get('/laporan', [LaporanController::class, 'index']);
});
