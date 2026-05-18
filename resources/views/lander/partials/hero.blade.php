<header class="max-w-7xl mx-auto px-6 py-24 text-center">
    <h1 class="text-6xl font-black text-zinc-900 dark:text-white mb-6 leading-tight">
        {{ __('messages.lander.hero_title') }}<br/>
        <span class="text-indigo-600 italic">{{ __('messages.lander.hero_subtitle') }}</span>
    </h1>
    <p class="text-xl text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto mb-12">
        {{ __('messages.lander.hero_description') }}
    </p>
    
    <div class="flex flex-col md:flex-row items-center justify-center gap-4">
        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-10 py-4 rounded-full text-xl font-bold shadow-2xl hover:bg-indigo-700 transition transform hover:scale-105">
            {{ __('messages.lander.cta_trial') }}
        </a>
        <a href="{{ route('child.login') }}" target="_blank" class="bg-white dark:bg-zinc-900 border-4 border-indigo-200 dark:border-zinc-800 px-10 py-4 rounded-full text-xl font-bold hover:border-indigo-400 dark:hover:border-indigo-500 transition text-zinc-900 dark:text-white">
            {{ __('messages.lander.cta_demo') }}
        </a>
    </div>
</header>
