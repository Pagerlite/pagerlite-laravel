<?php

declare(strict_types=1);
use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | PagerLite Path
    |--------------------------------------------------------------------------
    |
    | The URI path where the PagerLite dashboard is accessible from. All
    | dashboard routes are registered under this prefix.
    |
    */

    'path' => env('PAGERLITE_PATH', 'pagerlite'),

    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | The host application's user model. Dashboard actions (acknowledging or
    | resolving an incident) are attributed to the authenticated user of
    | the host application, referenced by its ID.
    |
    */

    'user_model' => env('PAGERLITE_USER_MODEL', User::class),

    /*
    |--------------------------------------------------------------------------
    | API Token
    |--------------------------------------------------------------------------
    |
    | External tools create incidents by sending a POST request to the
    | events endpoint with this bearer token.
    |
    */

    'token' => env('PAGERLITE_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Rotation
    |--------------------------------------------------------------------------
    |
    | The weekly on-call rotation starts on this date and rotates through
    | the members list in position order, one member per week. Weeks are
    | interpreted in the given timezone.
    |
    */

    'rotation' => [
        'starts_on' => env('PAGERLITE_ROTATION_STARTS_ON'),
        'timezone' => env('PAGERLITE_ROTATION_TIMEZONE', 'UTC'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Escalation
    |--------------------------------------------------------------------------
    |
    | When an incident is not acknowledged within the timeout (in seconds),
    | the next engineer in the rotation is notified.
    |
    */

    'escalation' => [
        'timeout' => (int) env('PAGERLITE_ESCALATION_TIMEOUT', 300),
    ],

];
