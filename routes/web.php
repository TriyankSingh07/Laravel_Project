<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\MasterTransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TeamController;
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

Route::get('team', [TeamController::class, 'index'])->name('team.index');
Route::get('team/create', [TeamController::class, 'create'])->name('team.create');
Route::post('team/store', [TeamController::class, 'store'])->name('team.store');
Route::get('team/edit/{id}', [TeamController::class, 'edit'])->name('team.edit');
Route::put('team/update/{id}', [TeamController::class, 'update'])->name('team.update');

Route::get('member', [MemberController::class, 'index'])->name('member.index');
Route::get('member/create', [MemberController::class, 'create'])->name('member.create');
Route::post('member/store', [MemberController::class, 'store'])->name('member.store');
Route::get('member/edit/{id}', [MemberController::class, 'edit'])->name('member.edit');
Route::put('member/update/{id}', [MemberController::class, 'update'])->name('member.update');