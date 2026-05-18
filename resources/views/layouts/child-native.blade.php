<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} - Child Sandbox</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-indigo-50 dark:bg-zinc-950 font-sans antialiased overflow-hidden select-none">
        <main class="h-screen w-screen flex items-center justify-center p-8">
            {{ $slot }}
        </main>
        
        @livewireScripts
        <flux:toast />
    </body>
</html>
