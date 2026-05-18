<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>KidiNet.de - {{ __('Safe Internet for Kids') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-indigo-50 dark:bg-zinc-950 font-sans antialiased">
        <nav class="p-6 flex items-center justify-between max-w-7xl mx-auto w-full">
            <div class="flex items-center space-x-2">
                <div class="bg-indigo-600 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <span class="text-2xl font-bold text-indigo-900 dark:text-white uppercase tracking-tighter">KidiNet</span>
            </div>
            
            <div class="space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-indigo-600 dark:text-indigo-400 font-semibold">{{ __('Parent Portal') }}</a>
                @else
                    <a href="{{ route('login') }}" class="text-zinc-600 dark:text-zinc-400 font-medium">{{ __('Guardian Login') }}</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-full font-bold shadow-lg hover:bg-indigo-700 transition">{{ __('Sign Up') }}</a>
                @endauth
            </div>
        </nav>

        <header class="max-w-7xl mx-auto px-6 py-24 text-center">
            <h1 class="text-6xl font-black text-zinc-900 dark:text-white mb-6 leading-tight">
                {{ __('The Safe, Walled-Garden') }}<br/>
                <span class="text-indigo-600 italic">{{ __('Internet for Kids.') }}</span>
            </h1>
            <p class="text-xl text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto mb-12">
                {{ __('Give your children the freedom to explore the web in a zero-trust environment controlled entirely by you. No ads, no tracking, just pure exploration.') }}
            </p>
            
            <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-10 py-4 rounded-full text-xl font-bold shadow-2xl hover:bg-indigo-700 transition transform hover:scale-105">
                    {{ __('Start Your Free Trial') }}
                </a>
                <a href="{{ route('child.login') }}" target="_blank" class="bg-white dark:bg-zinc-900 border-4 border-indigo-200 dark:border-zinc-800 px-10 py-4 rounded-full text-xl font-bold hover:border-indigo-400 transition">
                    {{ __('View Sandbox Demo') }}
                </a>
            </div>
        </header>

        <section class="max-w-7xl mx-auto px-6 pb-24 grid md:grid-cols-3 gap-12 text-center">
            <div class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-xl border border-zinc-100 dark:border-zinc-800">
                <div class="bg-blue-100 dark:bg-blue-900/30 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A10.003 10.003 0 0012 3c1.708 0 3.342.43 4.788 1.185l.054.09A9.954 9.954 0 0117.247 20.571L17.247 20.571M12 11a10.003 10.003 0 01-3.44 9.571m3.44-9.571a10.003 10.003 0 003.44 9.571M12 11v9m0-9c-1.127 0-2.138.455-2.88 1.185l.054.09"></path></svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">{{ __('Zero-Trust Browsing') }}</h3>
                <p class="text-zinc-600 dark:text-zinc-400">{{ __('Children can only access domains you explicitly whitelist. The rest of the web simply doesn\'t exist.') }}</p>
            </div>
            
            <div class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-xl border border-zinc-100 dark:border-zinc-800">
                <div class="bg-indigo-100 dark:bg-indigo-900/30 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 text-indigo-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">{{ __('Family Messenger') }}</h3>
                <p class="text-zinc-600 dark:text-zinc-400">{{ __('A secure place for siblings to chat. Parents have full visibility into message history.') }}</p>
            </div>

            <div class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-xl border border-zinc-100 dark:border-zinc-800">
                <div class="bg-orange-100 dark:bg-orange-900/30 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 text-orange-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">{{ __('Parent Codes') }}</h3>
                <p class="text-zinc-600 dark:text-zinc-400">{{ __('Generate temporary codes to unlock features while your child is logged in, without ever sharing your password.') }}</p>
            </div>
        </section>

        <footer class="p-12 text-center text-zinc-500 border-t border-zinc-200 dark:border-zinc-800">
            <p>&copy; {{ date('Y') }} KidiNet.de - {{ __('Safe Digital Spaces for the Next Generation.') }}</p>
        </footer>
    </body>
</html>
