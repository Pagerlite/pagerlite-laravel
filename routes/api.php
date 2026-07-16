<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pagerlite\Laravel\Http\Controllers\Api\EventController;
use Pagerlite\Laravel\Http\Middleware\ForceJson;
use Pagerlite\Laravel\Http\Middleware\VerifyToken;

Route::post('api/events/{token?}', EventController::class)
    ->middleware([ForceJson::class, VerifyToken::class])
    ->name('api.events.store');
