<!doctype html>
<html lang="ja">
<head>
    @include('layouts.parts.header_assets')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ config('app.name') }}</title>
</head>
<body>
    {{ $slot }}
</body>
</html>
