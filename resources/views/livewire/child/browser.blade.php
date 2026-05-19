<div class="flex flex-col h-full bg-white dark:bg-zinc-950 rounded-[2rem] overflow-hidden shadow-inner">
    <!-- Browser Toolbar -->
    <div class="p-4 bg-zinc-100 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800 flex items-center space-x-4">
        <div class="flex space-x-2">
            <button wire:click="resetBrowser" class="p-2 rounded-full hover:bg-zinc-200 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400">
                <flux:icon icon="home" variant="mini" />
            </button>
            <button class="p-2 rounded-full hover:bg-zinc-200 dark:hover:bg-zinc-800 text-zinc-300 dark:text-zinc-700 cursor-not-allowed">
                <flux:icon icon="chevron-left" variant="mini" />
            </button>
            <button class="p-2 rounded-full hover:bg-zinc-200 dark:hover:bg-zinc-800 text-zinc-300 dark:text-zinc-700 cursor-not-allowed">
                <flux:icon icon="chevron-right" variant="mini" />
            </button>
        </div>

        <div class="flex-1">
            <form wire:submit="navigate">
                <flux:input 
                    wire:model="url" 
                    placeholder="{{ __('Enter a website address...') }}" 
                    class="w-full !rounded-full !bg-white dark:!bg-zinc-950 shadow-sm"
                    icon="globe-alt"
                />
            </form>
        </div>

        <button wire:click="navigate" class="p-2 bg-indigo-600 text-white rounded-full shadow-lg hover:bg-indigo-700 transition">
            <flux:icon icon="arrow-right" variant="mini" />
        </button>
    </div>

    <!-- Browser Content -->
    <div class="flex-1 overflow-y-auto relative">
        @if($currentView === 'home')
            <div class="p-12 flex flex-col items-center justify-center min-h-full">
                <div class="w-32 h-32 bg-indigo-100 dark:bg-indigo-900/30 rounded-[3rem] flex items-center justify-center mb-8 shadow-xl">
                    <flux:icon icon="globe-alt" class="size-16 text-indigo-600" />
                </div>
                
                <flux:heading size="xl" class="mb-2">{{ __('Safe Search & Explore') }}</flux:heading>
                <flux:text class="mb-12 text-center max-w-md">{{ __('Type a website address above or explore your favorite sites below.') }}</flux:text>

                <div class="w-full max-w-2xl mb-12">
                    <form wire:submit="search">
                        <flux:input 
                            wire:model="searchQuery" 
                            size="lg" 
                            placeholder="{{ __('Search the web safely...') }}" 
                            class="!rounded-[2rem] shadow-xl"
                            icon="magnifying-glass"
                        />
                    </form>
                </div>

                <div class="w-full max-w-4xl">
                    <flux:heading size="lg" class="mb-6 px-4">{{ __('Favorite Places') }}</flux:heading>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 px-4">
                        @foreach($allowlistedDomains as $domain)
                            <button wire:click="$set('url', '{{ $domain }}'); navigate();" class="p-6 bg-zinc-50 dark:bg-zinc-900/50 rounded-3xl border border-zinc-200 dark:border-zinc-800 hover:border-indigo-400 hover:shadow-lg transition-all text-center">
                                <div class="size-12 bg-white dark:bg-zinc-800 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                                    <flux:icon icon="globe-alt" variant="mini" class="text-indigo-500" />
                                </div>
                                <flux:text font="medium" size="sm" class="truncate">{{ $domain }}</flux:text>
                            </button>
                        @endforeach

                        @if(empty($allowlistedDomains))
                            <div class="col-span-full p-8 bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-800/30 rounded-3xl text-center">
                                <flux:icon icon="exclamation-triangle" class="text-orange-500 mx-auto mb-2" />
                                <flux:text size="sm" color="orange">{{ __('Ask your parents to add websites to your allowlist!') }}</flux:text>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @elseif($currentView === 'browsing')
            <div class="absolute inset-0 flex flex-col">
                <div class="p-4 bg-green-50 dark:bg-green-900/20 border-b border-green-100 dark:border-green-800/30 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <flux:icon icon="check-circle" variant="mini" class="text-green-600" />
                        <flux:text size="sm" color="green" font="semibold">{{ __('This site is verified as safe.') }}</flux:text>
                    </div>
                    <flux:text size="xs" color="green" class="uppercase tracking-widest">{{ __('Guardian Enabled') }}</flux:text>
                </div>
                
                <div class="flex-1 flex flex-col items-center justify-center bg-zinc-50 dark:bg-zinc-900/30 text-center p-12">
                    <div class="size-20 bg-white dark:bg-zinc-800 rounded-3xl flex items-center justify-center mb-6 shadow-md border border-zinc-200 dark:border-zinc-800">
                         <flux:icon icon="globe-alt" class="size-10 text-indigo-600" />
                    </div>
                    <flux:heading size="xl">{{ __('Viewing: :host', ['host' => parse_url($url, PHP_URL_HOST)]) }}</flux:heading>
                    <flux:text class="mt-4 max-w-md">{{ __('In a real app, the content from :url would be displayed here securely.', ['url' => $url]) }}</flux:text>
                    
                    <div class="mt-12 p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-lg border border-zinc-200 dark:border-zinc-800 w-full max-w-xl">
                        <flux:text variant="subtle">{{ __('Safety Report') }}</flux:text>
                        <div class="mt-4 space-y-4">
                            <div class="flex items-center justify-between">
                                <flux:text size="sm">{{ __('Domain on Allowlist') }}</flux:text>
                                <flux:badge size="sm" color="green" icon="check">{{ __('Yes') }}</flux:badge>
                            </div>
                            <flux:separator />
                            <div class="flex items-center justify-between">
                                <flux:text size="sm">{{ __('HTTPS Encrypted') }}</flux:text>
                                <flux:badge size="sm" color="green" icon="check">{{ __('Yes') }}</flux:badge>
                            </div>
                             <flux:separator />
                            <div class="flex items-center justify-between">
                                <flux:text size="sm">{{ __('Tracker Blocking') }}</flux:text>
                                <flux:badge size="sm" color="green" icon="check">{{ __('Active') }}</flux:badge>
                            </div>
                        </div>
                    </div>

                    <flux:button wire:click="resetBrowser" variant="ghost" class="mt-8">{{ __('Back to Home') }}</flux:button>
                </div>
            </div>
        @elseif($currentView === 'blocked')
             <div class="absolute inset-0 flex flex-col items-center justify-center bg-zinc-50 dark:bg-zinc-900 p-12 text-center">
                <div class="size-24 bg-red-100 dark:bg-red-900/30 rounded-[2rem] flex items-center justify-center mb-8 shadow-xl animate-bounce">
                    <flux:icon icon="lock-closed" class="size-12 text-red-600" />
                </div>
                
                <flux:heading size="xl" class="text-red-600 mb-4">{{ __('Oops! Access Blocked') }}</flux:heading>
                <flux:text class="mb-8 max-w-md text-lg">
                    {{ __('The site ":host" is not on your safe list yet.', ['host' => parse_url($blockedUrl, PHP_URL_HOST)]) }}
                </flux:text>

                <div class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-lg border border-red-200 dark:border-red-900/30 w-full max-w-md">
                    <flux:heading size="lg" class="mb-4">{{ __('What happened?') }}</flux:heading>
                    <flux:text size="sm">
                        {{ __('To keep you safe, your parents only allow specific websites. If you think this site should be allowed, please ask them to add it to your allowlist.') }}
                    </flux:text>
                </div>

                <div class="mt-12 flex space-x-4">
                    <flux:button wire:click="resetBrowser" variant="primary" size="lg" icon="home">
                        {{ __('Back to Safe Zone') }}
                    </flux:button>
                </div>
            </div>
        @endif
    </div>
</div>
