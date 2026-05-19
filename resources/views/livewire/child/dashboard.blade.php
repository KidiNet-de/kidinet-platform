<div class="flex h-[90vh] w-full max-w-6xl bg-white dark:bg-zinc-900 rounded-[3rem] shadow-2xl overflow-hidden border-8 border-indigo-200 dark:border-zinc-800">
    <!-- Sidebar -->
    <div class="w-24 bg-indigo-600 dark:bg-zinc-950 flex flex-col items-center py-8 space-y-8">
        <x-kidi-avatar :model="$activeChild" size="xl" class="size-16 ring-4 ring-indigo-400" />
        
        <div class="flex-1 flex flex-col space-y-6">
            <button wire:click="switchApp('home')" class="p-3 rounded-2xl transition {{ $currentApp === 'home' ? 'bg-white text-indigo-600' : 'bg-white/10 text-white/70 hover:bg-white/20' }}">
                <flux:icon icon="home" size="lg" />
            </button>

            @foreach($activeChild->applications as $app)
                @if($app->pivot->is_enabled)
                    <button wire:click="switchApp('{{ $app->slug }}')" class="p-3 rounded-2xl transition {{ $currentApp === $app->slug ? 'bg-white text-indigo-600' : 'bg-white/10 text-white/70 hover:bg-white/20' }}">
                        <flux:icon :icon="$app->icon" size="lg" />
                    </button>
                @endif
            @endforeach

            @if($activeChild->messenger_enabled && !$activeChild->applications->contains('slug', 'kidi-messenger'))
                <button wire:click="switchApp('kidi-messenger')" class="p-3 rounded-2xl transition {{ $currentApp === 'kidi-messenger' ? 'bg-white text-indigo-600' : 'bg-white/10 text-white/70 hover:bg-white/20' }}">
                    <flux:icon icon="chat-bubble-left-right" size="lg" />
                </button>
            @endif
        </div>

        <div class="space-y-4">
            <flux:modal.trigger name="parent-code-modal">
                <button class="p-3 bg-orange-400 rounded-2xl text-white hover:bg-orange-500 transition shadow-lg">
                    <flux:icon icon="shield-check" size="lg" />
                </button>
            </flux:modal.trigger>

            <button wire:click="logout" class="p-3 bg-red-400 rounded-2xl text-white hover:bg-red-500 transition shadow-lg">
                <flux:icon icon="arrow-right-start-on-rectangle" size="lg" />
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col p-8 bg-zinc-50 dark:bg-zinc-900/50 overflow-hidden">
        <div class="flex items-center justify-between mb-8">
            <div>
                <flux:heading size="xl">{{ __('Welcome back, :name!', ['name' => $activeChild->pseudonym]) }}</flux:heading>
                <flux:text>{{ __('Exploring: :app', ['app' => ucfirst(str_replace('-', ' ', $currentApp))]) }}</flux:text>
            </div>
            @if($isUnlocked)
                <flux:badge color="orange" icon="lock-open">{{ __('Guardian Access Active') }}</flux:badge>
            @endif
        </div>

        <div class="flex-1 overflow-y-auto">
            @if($currentApp === 'home')
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($activeChild->applications as $app)
                        <button wire:click="switchApp('{{ $app->slug }}')" class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-lg text-center hover:scale-105 transition border-4 border-transparent hover:border-indigo-400">
                            <div class="bg-indigo-100 dark:bg-indigo-900/30 w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-6 text-indigo-600">
                                <flux:icon :icon="$app->icon" class="w-10 h-10" />
                            </div>
                            <flux:heading size="lg">{{ $app->name }}</flux:heading>
                            <flux:text size="sm" class="mt-2">{{ $app->description }}</flux:text>
                        </button>
                    @endforeach
                    
                    @if($activeChild->messenger_enabled && !$activeChild->applications->contains('slug', 'kidi-messenger'))
                         <button wire:click="switchApp('kidi-messenger')" class="p-8 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-lg text-center hover:scale-105 transition border-4 border-transparent hover:border-indigo-400">
                            <div class="bg-indigo-100 dark:bg-indigo-900/30 w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-6 text-indigo-600">
                                <flux:icon icon="chat-bubble-left-right" class="w-10 h-10" />
                            </div>
                            <flux:heading size="lg">{{ __('Messenger') }}</flux:heading>
                            <flux:text size="sm" class="mt-2">{{ __('Chat with your siblings.') }}</flux:text>
                        </button>
                    @endif
                </div>
            @elseif($currentApp === 'kidi-messenger' || $currentApp === 'messenger')
                <livewire:child.messenger.chat :activeChild="$activeChild" />
            @elseif($currentApp === 'kidi-social')
                <livewire:child.social :activeChild="$activeChild" />
            @elseif($currentApp === 'kidi-browser')
                <livewire:child.browser :activeChild="$activeChild" />
            @elseif($currentApp === 'kidi-youtube')
                <livewire:child.youtube :activeChild="$activeChild" />
            @elseif($currentApp === 'kidi-companion')
                <livewire:child.companion :activeChild="$activeChild" />
            @else
                <div class="h-full flex flex-col items-center justify-center text-center">
                    <flux:icon icon="puzzle-piece" size="xl" class="text-zinc-300 dark:text-zinc-700 mb-4" />
                    <flux:heading size="lg">{{ __('App Loading...') }}</flux:heading>
                    <flux:text>{{ __('The :app application is under construction.', ['app' => $currentApp]) }}</flux:text>
                    <flux:button wire:click="switchApp('home')" variant="ghost" class="mt-4">{{ __('Go Home') }}</flux:button>
                </div>
            @endif
        </div>
    </div>

    <!-- Parent Code Modal -->
    <flux:modal name="parent-code-modal" class="max-w-sm">
        <div class="text-center">
            <flux:icon icon="key" size="xl" class="mx-auto mb-4 text-orange-500" />
            <flux:heading>{{ __('Guardian Verification') }}</flux:heading>
            <flux:text class="mb-6">{{ __('Enter your 6-digit parent code to unlock advanced settings.') }}</flux:text>
            
            <form wire:submit.prevent="verifyParentCode" class="space-y-4">
                <flux:field>
                    <flux:input wire:model="parentCode" placeholder="ABCDEF" class="text-center text-xl font-mono tracking-widest uppercase" maxlength="6" />
                    @if($error)
                        <flux:error>{{ $error }}</flux:error>
                    @endif
                </flux:field>
                <flux:button type="submit" variant="primary" class="w-full">{{ __('Verify Code') }}</flux:button>
            </form>
        </div>
    </flux:modal>
</div>
