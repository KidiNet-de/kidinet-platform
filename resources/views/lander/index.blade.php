<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>KidiNet.de - {{ __('Safe Internet for Kids') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-indigo-50 dark:bg-zinc-950 font-sans antialiased transition-colors duration-300">
        <div class="min-h-screen flex flex-col">
            @include('lander.partials.nav')
            
            <main class="flex-1">
                @include('lander.partials.hero')
                @include('lander.partials.features')
            </main>

            @include('lander.partials.footer')
        </div>

        @fluxScripts
    </body>
</html>
