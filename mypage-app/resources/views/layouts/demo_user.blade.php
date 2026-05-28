<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.parts.header_assets')
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" type="text/css" href="{{ Vite::asset('resources/css/scss/pc.scss') }}">
        <link rel="stylesheet" type="text/css" media="(max-width:768px)" href="{{ Vite::asset('resources/css/scss/sp.scss') }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
    </head>
    <body>

        @include('layouts.parts.pconly')

        @yield('content')

    </body>
</html>
