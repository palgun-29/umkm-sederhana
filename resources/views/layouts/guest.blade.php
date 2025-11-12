<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">

    <div class="flex min-h-screen bg-white">

        <div class="w-1/2 relative hidden lg:block">
            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                 alt="Produk UMKM"
                 class="absolute inset-0 w-full h-full object-cover">
            
            <div class="absolute inset-0 bg-indigo-800 opacity-70"></div>

            <div class="relative z-10 flex flex-col items-center justify-center h-full p-12 text-white">
                <a href="{{ route('home') }}" wire:navigate>
                    <x-application-logo class="w-20 h-20 fill-current" />
                </a>
                <h1 class="text-4xl font-bold text-center mt-6">
                    Selamat Datang
                </h1>
                <p class="text-lg text-center mt-2">
                    Masuk untuk mulai berbelanja produk lokal terbaik.
                </p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 overflow-y-auto">
            <div class="w-full max-w-md">
                
                <div class="lg:hidden mb-6 flex justify-center">
                    <a href="{{ route('home') }}" wire:navigate>
                        <x-application-logo class="w-16 h-16 fill-current text-gray-500" />
                    </a>
                </div>

                {{ $slot }}
                
            </div>
        </div>

    </div>
</body>
</html>