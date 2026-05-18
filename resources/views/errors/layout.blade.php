<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') - {{ config('app.name') }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen">
        <div class="max-w-md w-full text-center p-8 bg-white shadow-lg rounded-lg">
            <h1 class="text-6xl font-bold text-indigo-600 mb-4">@yield('code')</h1>
            <h2 class="text-2xl font-semibold text-gray-800 mb-2">@yield('title')</h2>
            <p class="text-gray-600 mb-8">@yield('message')</p>
            <a href="{{ url('/') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition duration-300">
                {{ __('messages.error.back_to_home') }}
            </a>
        </div>
    </body>
</html>
