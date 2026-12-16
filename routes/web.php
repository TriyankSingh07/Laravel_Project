<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\MasterTransactionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::view('/blank', 'pages.blank')->name('blank');

Route::get('/master', [MasterTransactionController::class, 'index'])->name('master.index');
Route::get('/master/create', [MasterTransactionController::class, 'create'])->name('master.create');
Route::post('/master/store', [MasterTransactionController::class, 'store'])->name('master.store');
Route::get('/master/edit/{id}', [MasterTransactionController::class, 'edit'])->name('master.edit');
Route::put('/master/update/{id}', [MasterTransactionController::class, 'update'])->name('master.update');

Route::get('client', [ClientController::class, 'index'])->name('client.index');
Route::get('client/create', [ClientController::class, 'create'])->name('client.create');
Route::post('client/store', [ClientController::class, 'store'])->name('client.store');
Route::get('client/edit/{id}', [ClientController::class, 'edit'])->name('client.edit');
Route::put('client/update/{id}', [ClientController::class, 'update'])->name('client.update');