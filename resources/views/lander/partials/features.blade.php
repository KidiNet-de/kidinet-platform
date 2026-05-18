<section class="max-w-7xl mx-auto px-6 pb-24 grid md:grid-cols-3 gap-12 text-center">
    <div class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-xl border border-zinc-100 dark:border-zinc-800 transition hover:shadow-2xl">
        <div class="bg-blue-100 dark:bg-blue-900/30 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 text-blue-600">
            <flux:icon icon="globe-alt" size="xl" />
        </div>
        <h3 class="text-2xl font-bold mb-4 text-zinc-900 dark:text-white">{{ __('messages.lander.feature_browsing_title') }}</h3>
        <p class="text-zinc-600 dark:text-zinc-400">{{ __('messages.lander.feature_browsing_desc') }}</p>
    </div>
    
    <div class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-xl border border-zinc-100 dark:border-zinc-800 transition hover:shadow-2xl">
        <div class="bg-indigo-100 dark:bg-indigo-900/30 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 text-indigo-600">
            <flux:icon icon="chat-bubble-left-right" size="xl" />
        </div>
        <h3 class="text-2xl font-bold mb-4 text-zinc-900 dark:text-white">{{ __('messages.lander.feature_messenger_title') }}</h3>
        <p class="text-zinc-600 dark:text-zinc-400">{{ __('messages.lander.feature_messenger_desc') }}</p>
    </div>

    <div class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-xl border border-zinc-100 dark:border-zinc-800 transition hover:shadow-2xl">
        <div class="bg-orange-100 dark:bg-orange-900/30 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 text-orange-600">
            <flux:icon icon="key" size="xl" />
        </div>
        <h3 class="text-2xl font-bold mb-4 text-zinc-900 dark:text-white">{{ __('messages.lander.feature_codes_title') }}</h3>
        <p class="text-zinc-600 dark:text-zinc-400">{{ __('messages.lander.feature_codes_desc') }}</p>
    </div>
</section>
