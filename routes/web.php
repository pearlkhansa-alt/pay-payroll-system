<?php

use App\Http\Controllers\EmployeeContoller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Kelola Karyawan
Route::middleware('auth')->controller(EmployeeContoller::class)->group(function () {
    Route::get('karyawan/index', 'index')->name('karyawan.index'); //untuk menampilkan data
    Route::get('karyawan/create', 'create')->name('karyawan.create'); //untuk menampilkan form tambah data
    Route::post('karyawan/store', 'store')->name('karyawan.store'); //untuk meyimpan data baru ke database
    Route::get('karyawan/edit/{id}', 'edit')->name('karyawan.edit'); //menampilkan data karyawan yang sudah diinputkan ke database
    Route::put('karyawan/update/{id}', 'update')->name('karyawan.update'); //mengupdate data karyawan yang sudah diinputkan ke database 
    Route::delete('karyawan/delete/{id}', 'destroy')->name('karyawan.destroy'); //menghapus data karyawan
});

// Kelolo Gaji
Route::middleware('auth')->controller(SalaryController::class)->group(function () {
    Route::get('gaji/index', 'index')->name('gaji.index'); //untuk menampilkan data
    Route::get('gaji/create/{employeeId}', 'create')->name('gaji.create');
    Route::post('gaji/store', 'store')->name('gaji.store');
    Route::get('gaji/show/{id}', 'show')->name('gaji.show');
    Route::get('gaji/download/{id}', 'download')->name('gaji.download');
    Route::delete('gaji/delete/{id}', 'delete')->name('gaji.delete');
});
require __DIR__ . '/auth.php';
