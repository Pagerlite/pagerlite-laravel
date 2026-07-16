<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pagerlite\Laravel\Http\Controllers\DashboardController;
use Pagerlite\Laravel\Http\Controllers\MemberController;
use Pagerlite\Laravel\Http\Controllers\MemberOrderController;
use Pagerlite\Laravel\Http\Controllers\MemberRestoreController;

Route::get('/', DashboardController::class)->name('dashboard');

Route::put('members/order', MemberOrderController::class)
    ->name('members.order');

Route::post('members/{member}/restore', MemberRestoreController::class)
    ->name('members.restore')
    ->withTrashed();

Route::resource('members', MemberController::class)
    ->only(['index', 'store', 'update', 'destroy']);
