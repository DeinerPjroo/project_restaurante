<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/mesas', function () {
    return view('admin.mesas');
})->name('admin.mesas');

Route::get('/admin/cocina', [\App\Http\Controllers\Admin\CocinaController::class, 'index'])->name('admin.cocina');
Route::get('/admin/caja', [\App\Http\Controllers\Admin\CajaController::class, 'index'])->name('admin.caja');

