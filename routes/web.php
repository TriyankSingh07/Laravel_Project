<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectLinkController;
use App\Http\Controllers\ProjectRemarkController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TechnologyController;
use App\Http\Helper\CommonHelper;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::view('/blank', 'pages.blank')->name('blank');

Route::get('transaction', [TransactionController::class, 'index'])->name('transaction.index');
Route::get('transaction/create', [TransactionController::class, 'create'])->name('transaction.create');
Route::post('transaction/store', [TransactionController::class, 'store'])->name('transaction.store');
Route::get('transaction/edit/{id}', [TransactionController::class, 'edit'])->name('transaction.edit');
Route::put('transaction/update/{id}', [TransactionController::class, 'update'])->name('transaction.update');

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

Route::get('technology', [TechnologyController::class, 'index'])->name('technology.index');
Route::get('technology/create', [TechnologyController::class, 'create'])->name('technology.create');
Route::post('technology/store', [TechnologyController::class, 'store'])->name('technology.store');
Route::get('technology/edit/{id}', [TechnologyController::class, 'edit'])->name('technology.edit');
Route::put('technology/update/{id}', [TechnologyController::class, 'update'])->name('technology.update');

Route::get('project', [ProjectController::class, 'index'])->name('project.index');
Route::get('project/create', [ProjectController::class, 'create'])->name('project.create');
Route::post('project/store', [ProjectController::class, 'store'])->name('project.store');
Route::get('project/edit/{id}', [ProjectController::class, 'edit'])->name('project.edit');
Route::put('project/update/{id}', [ProjectController::class, 'update'])->name('project.update');
Route::get('project/view/{id}', [ProjectController::class, 'show'])->name('project.view');

Route::get('project/remark/create/{projectId}', [ProjectRemarkController::class, 'create'])->name('project.remark.create');
Route::post('project/remark/store/{projectId}', [ProjectRemarkController::class, 'store'])->name('project.remark.store');
Route::get('project/remark/edit/{id}', [ProjectRemarkController::class, 'edit'])->name('project.remark.edit');
Route::put('project/remark/update/{id}', [ProjectRemarkController::class, 'update'])->name('project.remark.update');

Route::get('project/link/create/{projectId}', [ProjectLinkController::class, 'create'])->name('project.link.create');
Route::post('project/link/store/{projectId}', [ProjectLinkController::class, 'store'])->name('project.link.store');
Route::get('project/link/edit/{id}', [ProjectLinkController::class, 'edit'])->name('project.link.edit');
Route::put('project/link/update/{id}', [ProjectLinkController::class, 'update'])->name('project.link.update');

// Serve uploaded files from DATA_PATH (e.g. C:/myprojectData): /data/project/5/logo.jpg
Route::get('data/{path}', function (string $path) {
    $base = realpath(CommonHelper::basePath());
    $file = realpath($base . DIRECTORY_SEPARATOR . $path);

    abort_unless($base && $file && str_starts_with($file, $base . DIRECTORY_SEPARATOR) && is_file($file), 404);

    return response()->file($file);
})->where('path', '.*')->name('data.file');
