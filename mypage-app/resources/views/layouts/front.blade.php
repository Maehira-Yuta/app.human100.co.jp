<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @include('layouts.parts.header_assets')
    </head>
    <body>
        <header>
        </header>
        <main>
            <div>
                @yield('content')
            </div>
        </main>
        <footer>

        </footer>
    </body>
</html>
