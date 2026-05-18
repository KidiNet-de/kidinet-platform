<nav class="p-6 flex items-center justify-between max-w-7xl mx-auto w-full">
    <div class="flex items-center space-x-2">
        <div class="bg-indigo-600 p-2 rounded-lg">
            <flux:icon icon="shield-check" class="w-6 h-6 text-white" />
        </div>
        <span class="text-2xl font-bold text-indigo-900 dark:text-white uppercase tracking-tighter">KidiNet</span>
    </div>
    
    <div class="space-x-4 flex items-center">
        @auth
            <a href="{{ route('dashboard') }}" class="text-indigo-600 dark:text-indigo-400 font-semibold">{{ __('messages.parent_portal') }}</a>
        @else
            <a href="{{ route('login') }}" class="text-zinc-600 dark:text-zinc-400 font-medium hover:text-indigo-600 transition">{{ __('messages.guardian_login') }}</a>
            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-full font-bold shadow-lg hover:bg-indigo-700 transition">{{ __('messages.sign_up') }}</a>
        @endauth
    </div>
</nav>
