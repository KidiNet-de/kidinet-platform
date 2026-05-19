<div class="space-y-6">
    <div class="text-center max-w-xl mx-auto mb-12">
        <flux:heading size="xl" class="text-blue-600 mb-2">{{ __('KidiSocial Global Search') }}</flux:heading>
        <flux:text>{{ __('Find and contact other children across the KidiNet network!') }}</flux:text>
    </div>

    <div class="max-w-md mx-auto">
        <flux:field>
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Search by pseudonym (min 3 chars)...') }}" />
        </flux:field>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">
        @foreach($searchResults as $result)
            <div wire:key="{{ $result->id }}" class="p-6 bg-white dark:bg-zinc-900 border-2 border-blue-100 dark:border-zinc-800 rounded-[2rem] shadow-sm hover:shadow-md transition">
                <div class="flex flex-col items-center text-center">
                    <x-kidi-avatar :model="$result" :circle="false" size="xl" class="size-24 mb-4 rounded-3xl shadow-inner" />
                    <flux:heading size="lg">{{ $result->pseudonym }}</flux:heading>
                    <flux:text size="sm" variant="subtle" class="mb-4">{{ __('KidiNet Member') }}</flux:text>
                    
                    @if($result->social_bio)
                        <div class="px-4 py-3 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl italic text-sm text-zinc-600 dark:text-zinc-400 w-full mb-4">
                            "{{ $result->social_bio }}"
                        </div>
                    @endif
                    
                    <flux:button wire:click="startExternalConversation('{{ $result->id }}')" variant="primary" icon="chat-bubble-left-right" class="mt-2 w-full">
                        {{ __('Say Hello!') }}
                    </flux:button>
                </div>
            </div>
        @endforeach
    </div>

    @if(strlen($search) >= 3 && count($searchResults) === 0)
        <div class="text-center py-12">
            <flux:text variant="subtle">{{ __('No friends found with that name. Try something else!') }}</flux:text>
        </div>
    @endif
</div>
