<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">{{ __('Web Browser Allowlist') }}</flux:heading>
            <flux:text>{{ __('Manage the domains your family can access. The KidiNet browser blocks everything else.') }}</flux:text>
        </div>
    </div>

    <form wire:submit="addDomain" class="flex gap-2">
        <flux:input wire:model="newDomain" placeholder="e.g. wikipedia.org" class="flex-1" />
        <flux:button type="submit" variant="primary" icon="plus">{{ __('Add Domain') }}</flux:button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($this->domains as $domain)
            <div wire:key="{{ $domain->id }}" class="flex items-center justify-between p-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm group">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 dark:bg-blue-900/30 p-2 rounded-lg text-blue-600">
                        <flux:icon icon="globe-alt" size="sm" />
                    </div>
                    <flux:text font="medium">{{ $domain->domain }}</flux:text>
                </div>
                <flux:button wire:click="removeDomain('{{ $domain->id }}')" variant="ghost" size="sm" icon="trash" square class="opacity-0 group-hover:opacity-100 transition-opacity" />
            </div>
        @empty
            <div class="col-span-full p-12 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                <flux:icon icon="no-symbol" size="xl" class="mx-auto mb-4 text-zinc-300" />
                <flux:text variant="subtle">{{ __('No domains allowed yet. Add some to enable web browsing.') }}</flux:text>
            </div>
        @endforelse
    </div>
</div>
