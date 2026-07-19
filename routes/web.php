<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pagerlite\Laravel\Http\Controllers\DashboardController;
use Pagerlite\Laravel\Http\Controllers\EscalationController;
use Pagerlite\Laravel\Http\Controllers\EscalationOrderController;
use Pagerlite\Laravel\Http\Controllers\IncidentAcknowledgeController;
use Pagerlite\Laravel\Http\Controllers\IncidentController;
use Pagerlite\Laravel\Http\Controllers\IncidentResolveController;
use Pagerlite\Laravel\Http\Controllers\IncidentShowController;
use Pagerlite\Laravel\Http\Controllers\MemberController;
use Pagerlite\Laravel\Http\Controllers\MemberRestoreController;
use Pagerlite\Laravel\Http\Controllers\MemberShowController;
use Pagerlite\Laravel\Http\Controllers\ScheduleController;
use Pagerlite\Laravel\Http\Controllers\ShiftController;

Route::get('/', DashboardController::class)->name('dashboard');

Route::get('incidents', IncidentController::class)->name('incidents.index');

Route::get('incidents/{incident}', IncidentShowController::class)->name('incidents.show');

Route::post('incidents/{incident}/acknowledge', IncidentAcknowledgeController::class)
    ->name('incidents.acknowledge');

Route::post('incidents/{incident}/resolve', IncidentResolveController::class)
    ->name('incidents.resolve');

Route::get('schedule', ScheduleController::class)->name('schedule');

Route::resource('shifts', ShiftController::class)
    ->only(['store', 'update', 'destroy']);

Route::get('escalations', EscalationController::class)->name('escalations.index');

Route::put('escalations/order', EscalationOrderController::class)
    ->name('escalations.order');

Route::post('members/{member}/restore', MemberRestoreController::class)
    ->name('members.restore')
    ->withTrashed();

Route::get('members/{member}', MemberShowController::class)
    ->name('members.show')
    ->withTrashed();

Route::resource('members', MemberController::class)
    ->only(['index', 'store', 'destroy']);
