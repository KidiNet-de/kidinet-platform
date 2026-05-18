<footer class="p-12 text-center text-zinc-500 dark:text-zinc-400 border-t border-zinc-200 dark:border-zinc-800">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center space-x-2">
            <div class="bg-zinc-200 dark:bg-zinc-800 p-1.5 rounded-md">
                <flux:icon icon="shield-check" class="w-4 h-4" />
            </div>
            <span class="font-bold uppercase tracking-tighter text-zinc-900 dark:text-white">KidiNet</span>
        </div>
        
        <p>&copy; {{ date('Y') }} KidiNet.de - {{ __('messages.lander.footer_copy') }}</p>
        
        <div class="flex space-x-4">
            <a href="#" class="hover:text-indigo-600 transition">{{ __('messages.lander.privacy') }}</a>
            <a href="#" class="hover:text-indigo-600 transition">{{ __('messages.lander.terms') }}</a>
        </div>
    </div>
</footer>
