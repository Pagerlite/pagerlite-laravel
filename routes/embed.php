<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pagerlite\Laravel\Http\Controllers\EmbedCalendarController;
use Pagerlite\Laravel\Http\Middleware\VerifyEmbedToken;

Route::get('embed/calendar/{token}', EmbedCalendarController::class)
    ->middleware(VerifyEmbedToken::class)
    ->name('embed.calendar');
