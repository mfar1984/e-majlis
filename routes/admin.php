<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\StaffController;
use Illuminate\Support\Facades\Route;

/*
 | Panel admin di /admin. Setiap laluan menyemak kebenaran di pelayan;
 | menu yang disembunyikan dalam sidebar hanya untuk kekemasan.
 */
Route::middleware('guest:staff')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

Route::post('/language', [SessionController::class, 'language'])->name('language');

Route::middleware('throttle:20,1')->group(function () {
    Route::get('/invitation/{token}', [InvitationController::class, 'show'])->name('invitation');
    Route::post('/invitation/{token}', [InvitationController::class, 'store']);
});

Route::middleware(['auth:staff', 'auth.session', 'staff.active'])->group(function () {
    Route::get('/', OverviewController::class)->name('overview');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('/account', [AccountController::class, 'edit'])->name('account');
    Route::put('/account', [AccountController::class, 'update']);
    Route::put('/account/password', [AccountController::class, 'password'])->middleware('throttle:10,1')->name('account.password');

    Route::controller(StaffController::class)->prefix('users')->group(function () {
        Route::get('/', 'index')->middleware('can.do:users.view')->name('users');
        Route::post('/', 'store')->middleware('can.do:users.add');
        Route::put('/{staff}', 'update')->middleware('can.do:users.edit')->name('users.update');
        Route::post('/{staff}/suspend', 'suspend')->middleware('can.do:users.edit')->name('users.suspend');
        Route::post('/{staff}/activate', 'activate')->middleware('can.do:users.edit')->name('users.activate');
        Route::post('/{staff}/link', 'link')->middleware('can.do:users.edit')->name('users.link');
        Route::delete('/{staff}', 'destroy')->middleware('can.do:users.delete');
    });

    Route::controller(RoleController::class)->prefix('roles')->group(function () {
        Route::get('/', 'index')->middleware('can.do:roles.view')->name('roles');
        Route::get('/create', 'create')->middleware('can.do:roles.add')->name('roles.create');
        Route::post('/', 'store')->middleware('can.do:roles.add');
        Route::get('/{role}', 'edit')->middleware('can.do:roles.view')->name('roles.edit');
        Route::put('/{role}', 'update')->middleware('can.do:roles.edit');
        Route::delete('/{role}', 'destroy')->middleware('can.do:roles.delete');
    });

    Route::get('/logs', [LogController::class, 'index'])->middleware('can.do:logs.view')->name('logs');
    Route::get('/logs/export', [LogController::class, 'export'])->middleware('can.do:logs.view,special.export')->name('logs.export');

    Route::get('/{module}', ModuleController::class)->name('module');
});
