<div class="flex h-[90vh] w-full max-w-6xl bg-white dark:bg-zinc-900 rounded-[3rem] shadow-2xl overflow-hidden border-8 border-indigo-200 dark:border-zinc-800">
    <!-- Sidebar -->
    <div class="w-24 bg-indigo-600 dark:bg-zinc-950 flex flex-col items-center py-8 space-y-8">
        <flux:avatar src="https://ui-avatars.com/api/?name={{ urlencode($activeChild->pseudonym) }}&color=7F9CF5&background=EBF4FF&size=64" class="w-16 h-16 ring-4 ring-indigo-400" />
        
        <div class="flex-1 flex flex-col space-y-6">
            <button class="p-3 bg-white/20 rounded-2xl text-white hover:bg-white/30 transition">
                <flux:icon icon="home" size="lg" />
            </button>
            @if($activeChild->messenger_enabled)
                <button class="p-3 bg-white/10 rounded-2xl text-white/70 hover:bg-white/30 hover:text-white transition">
                    <flux:icon icon="chat-bubble-left-right" size="lg" />
                </button>
            @endif
            <button class="p-3 bg-white/10 rounded-2xl text-white/70 hover:bg-white/30 hover:text-white transition">
                <flux:icon icon="globe-alt" size="lg" />
            </button>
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
    <div class="flex-1 flex flex-col p-8 bg-zinc-50 dark:bg-zinc-900/50">
        <div class="flex items-center justify-between mb-8">
            <div>
                <flux:heading size="xl">{{ __('Welcome back, :name!', ['name' => $activeChild->pseudonym]) }}</flux:heading>
                <flux:text>{{ __('What would you like to do today?') }}</flux:text>
            </div>
            @if($isUnlocked)
                <flux:badge color="orange" icon="lock-open">{{ __('Guardian Access Active') }}</flux:badge>
            @endif
        </div>

        <div class="flex-1">
            @if($activeChild->messenger_enabled)
                <livewire:child.messenger.chat :activeChild="$activeChild" />
            @else
                <div class="h-full flex flex-col items-center justify-center text-center">
                    <flux:icon icon="lock-closed" size="xl" class="text-zinc-300 dark:text-zinc-700 mb-4" />
                    <flux:heading size="lg">{{ __('Features Restricted') }}</flux:heading>
                    <flux:text>{{ __('Ask your parents to enable the messenger for you!') }}</flux:text>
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
