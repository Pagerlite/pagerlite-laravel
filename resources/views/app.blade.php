<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>PagerLite</title>
        @php
            $pagerliteAsset = function (string $file): string {
                $path = public_path('vendor/pagerlite/'.$file);

                return asset('vendor/pagerlite/'.$file).(is_file($path) ? '?v='.md5_file($path) : '');
            };
        @endphp
        <link rel="icon" type="image/svg+xml" href="{{ $pagerliteAsset('favicon.svg') }}">
        <link rel="stylesheet" href="{{ $pagerliteAsset('app.css') }}">
    </head>
    <body>
        @inertia
        <script type="module" src="{{ $pagerliteAsset('app.js') }}"></script>
    </body>
</html>
