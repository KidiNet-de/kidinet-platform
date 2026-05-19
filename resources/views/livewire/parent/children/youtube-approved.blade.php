<div class="space-y-6">
    <div>
        <flux:heading size="xl">{{ __('Approved YouTube Channels') }}</flux:heading>
        <flux:text>{{ __('Manage which YouTube channels :name is allowed to watch.', ['name' => $child->pseudonym]) }}</flux:text>
    </div>

    <form wire:submit="addChannel" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <flux:input wire:model="channelName" placeholder="{{ __('Channel Name (e.g. Cocomelon)') }}" class="md:col-span-1" />
        <flux:input wire:model="channelId" placeholder="{{ __('Channel ID (e.g. UC...)') }}" class="md:col-span-1" />
        <flux:button type="submit" variant="primary" icon="plus">{{ __('Approve Channel') }}</flux:button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($this->channels as $channel)
            <div wire:key="{{ $channel->id }}" class="flex items-center justify-between p-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm group">
                <div class="flex items-center space-x-3 overflow-hidden">
                    <div class="bg-red-100 dark:bg-red-900/30 p-2 rounded-lg text-red-600 shrink-0">
                        <flux:icon icon="play" size="sm" />
                    </div>
                    <div class="min-w-0">
                        <flux:text font="medium" class="truncate">{{ $channel->channel_name }}</flux:text>
                        <flux:text size="xs" variant="subtle" class="truncate font-mono">{{ $channel->channel_id }}</flux:text>
                    </div>
                </div>
                <flux:button wire:click="removeChannel('{{ $channel->id }}')" variant="ghost" size="sm" icon="trash" square class="opacity-0 group-hover:opacity-100 transition-opacity shrink-0" />
            </div>
        @empty
            <div class="col-span-full p-12 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                <flux:icon icon="video-camera" size="xl" class="mx-auto mb-4 text-zinc-300" />
                <flux:text variant="subtle">{{ __('No channels approved yet. Add some to enable YouTube access.') }}</flux:text>
            </div>
        @endforelse
    </div>
</div>
