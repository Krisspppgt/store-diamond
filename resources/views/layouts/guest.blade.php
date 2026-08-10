<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'KrissStore') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=rajdhani:500,600,700|plus-jakarta-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg font-sans antialiased min-h-screen">
    @include('layouts.navigation')

    <div class="relative overflow-hidden">
        {{-- Diamond backdrop --}}
        <div class="absolute -left-32 top-20 opacity-60 pointer-events-none select-none hidden lg:block">
            <svg width="480" height="480" viewBox="0 0 620 620" fill="none">
                <polygon points="310,40 460,180 310,320 160,180" fill="#131B2E"/>
                <polygon points="160,180 310,320 310,40" fill="#00D9FF" fill-opacity="0.15"/>
                <polygon points="460,180 310,320 310,40" fill="#FFB800" fill-opacity="0.12"/>
                <polygon points="310,320 460,180 560,300 310,560 60,300 160,180" fill="#131B2E" stroke="#1B2540" stroke-width="1"/>
                <polygon points="310,320 560,300 310,560" fill="#00D9FF" fill-opacity="0.08"/>
                <polygon points="310,320 60,300 310,560" fill="#FFB800" fill-opacity="0.06"/>
            </svg>
        </div>
        <div class="absolute -right-24 bottom-0 opacity-50 pointer-events-none select-none hidden lg:block">
            <svg width="400" height="400" viewBox="0 0 620 620" fill="none">
                <polygon points="310,40 460,180 310,320 160,180" fill="#131B2E"/>
                <polygon points="160,180 310,320 310,40" fill="#FFB800" fill-opacity="0.12"/>
                <polygon points="460,180 310,320 310,40" fill="#00D9FF" fill-opacity="0.10"/>
                <polygon points="310,320 460,180 560,300 310,560 60,300 160,180" fill="#131B2E" stroke="#1B2540" stroke-width="1"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
