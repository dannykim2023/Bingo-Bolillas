<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Bingo Admin') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-950 text-gray-200">
    
    {{-- 1. Sidebar --}}
    <x-sidebar />

    {{-- Contenedor Principal --}}
    <div class="min-h-screen pl-64 flex flex-col"> 
        
        {{-- 2. Nuestro Nuevo Header --}}
        <x-admin-header :title="$header ?? ''" />

        <main class="flex-grow p-8">
            {{ $slot }}
        </main>

    </div>
</body>
</html>