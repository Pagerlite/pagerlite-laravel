<?php

declare(strict_types=1);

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
