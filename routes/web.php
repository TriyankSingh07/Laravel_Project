<?php

use App\Http\Controllers\MasterTransactionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::view('/blank', 'pages.blank')->name('blank');

Route::get('/master', [MasterTransactionController::class, 'index'])->name('master.index');
