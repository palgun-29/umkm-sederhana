<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

            <footer class="bg-white border-t border-gray-200 mt-12">
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 text-center">
        <h4 class="font-semibold text-lg text-gray-800 mb-3">
            Kelompok 6
        </h4>
        
        <ul class="flex flex-wrap justify-center gap-x-8 gap-y-4 mb-4">
    
    <li class="text-center">
        <span class="block font-medium text-gray-800">Aby Alfatih</span>
        <span class="block text-sm text-gray-500">231011403185</span>
    </li>

    <li class="text-center">
        <span class="block font-medium text-gray-800">Muhammad Rifqi Alfaris</span>
        <span class="block text-sm text-gray-500">231011403428</span>
    </li>
    
    <li class="text-center">
        <span class="block font-medium text-gray-800">Palgunadi</span>
        <span class="block text-sm text-gray-500">231011400115</span>
    </li>
    
    <li class="text-center">
        <span class="block font-medium text-gray-800">Reinardus Di Caprio Kadju</span>
        <span class="block text-sm text-gray-500">231011400112</span>
    </li>
    
    <li class="text-center">
        <span class="block font-medium text-gray-800">Wisnu Kuntjoro Adji</span>
        <span class="block text-sm text-gray-500">231011403565</span>
    </li>
    
    <li class="text-center">
        <span class="block font-medium text-gray-800">Zukhruf Gharrick Marius</span>
        <span class="block text-sm text-gray-500">231011401735</span>
    </li>

</ul>
        
        <p class="text-sm text-gray-500">
            &copy; {{ date('Y') }} UMKM Sederhana. All rights reserved.
        </p>
    </div>
</footer>

        </div>
    </body>
</html>
