<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-png">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gray-100 dark:bg-[#09090b]">
    <div class="min-h-screen flex">

        <!-- Left Side (Hidden on Mobile) -->
        <div class="hidden md:flex md:w-1/2 items-center justify-center bg-white dark:bg-zinc-900">       
            <img
                src="{{ asset('images/contact.jpg') }}"
                alt="Authentication"
                class="w-full h-screen object-cover"
            >
        </div>

        <!-- Right Side (Always Visible) -->
        <div class="w-full md:w-1/2 flex items-center justify-center px-6 py-8">
            <div class="w-full max-w-md">

                <div class="mb-8 text-center">
                    <a href="/">
                        <x-application-logo class="w-48 h-20 fill-current text-gray-800 dark:text-gray-200 mx-auto" />
                    </a>
                </div>

                {{ $slot }}

            </div>
        </div>

    </div>
</body>
</html>
