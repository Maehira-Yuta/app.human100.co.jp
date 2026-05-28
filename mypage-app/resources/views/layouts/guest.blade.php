<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.parts.header_assets')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" type="text/css" href="{{ Vite::asset('resources/css/scss/pc.scss') }}">
        <link rel="stylesheet" type="text/css" media="(max-width:768px)" href="{{ Vite::asset('resources/css/scss/sp.scss') }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
    </head>
    <body class="vh-100">
        {{ $slot }}
    </body>
</html>
