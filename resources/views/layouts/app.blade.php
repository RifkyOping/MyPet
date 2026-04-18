<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MyPet') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-orange-50/30 dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 flex h-screen overflow-hidden">

    @include('layouts.navigation')

    <main class="flex-1 flex flex-col h-screen overflow-y-auto relative">

        @if (isset($header))
            <header class="h-16 shrink-0 bg-white/80 dark:bg-[#161615]/80 backdrop-blur-md border-b border-gray-100 dark:border-[#3E3E3A] px-8 sticky top-0 z-10 flex items-center">
                <div class="flex items-center justify-between w-full">
                    {{ $header }}
                </div>
            </header>
        @endif

        <div class="p-8">
            {{ $slot }}
        </div>
    </main>

</body>
</html>
