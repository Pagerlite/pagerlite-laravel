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
    | User Model
    |--------------------------------------------------------------------------
    |
    | The host application's user model. Dashboard actions (acknowledging or
    | resolving an incident) are attributed to the authenticated user of
    | the host application, referenced by its ID.
    |
    */

    'user_model' => env('PAGERLITE_USER_MODEL', App\Models\User::class),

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
    | Embed Token
    |--------------------------------------------------------------------------
    |
    | When set, the on-call calendar becomes viewable (read-only) without
    | logging in at /{path}/embed/calendar/{token} — handy for iframes
    | on wikis or status pages. Leave unset to disable embedding.
    |
    */

    'embed_token' => env('PAGERLITE_EMBED_TOKEN'),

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
