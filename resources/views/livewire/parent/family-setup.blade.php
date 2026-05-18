<div class="max-w-xl mx-auto mt-12 bg-white dark:bg-zinc-900 p-8 rounded-3xl shadow-xl border border-zinc-200 dark:border-zinc-800">
    <div class="text-center mb-8">
        <div class="bg-indigo-100 dark:bg-indigo-900/30 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 text-indigo-600">
            <flux:icon icon="home-modern" size="xl" />
        </div>
        <flux:heading size="xl">{{ __('Welcome to KidiNet!') }}</flux:heading>
        <flux:text>{{ __('To get started, please create your Family Unit. This will be the secure container for your children and their settings.') }}</flux:text>
    </div>

    <form wire:submit="createFamily" class="space-y-6">
        <flux:field>
            <flux:label>{{ __('Family Name') }}</flux:label>
            <flux:input wire:model="name" placeholder="{{ __('e.g., The Explorer Family') }}" autofocus />
            <flux:error name="name" />
        </flux:field>

        <flux:button type="submit" variant="primary" class="w-full">
            {{ __('Create Family & Continue') }}
        </flux:button>
    </form>

    <div class="mt-8 pt-6 border-t border-zinc-100 dark:border-zinc-800 text-center">
        <flux:text size="xs" variant="subtle">{{ __('You can invite other guardians to your family once it\'s created.') }}</flux:text>
    </div>
</div>
