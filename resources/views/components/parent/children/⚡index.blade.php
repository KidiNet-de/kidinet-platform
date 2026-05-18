<?php

use App\Models\ChildProfile;
use Livewire\Component;

new class extends Component
{
    public $showCreateModal = false;
    public $pseudonym;
    public $birth_year;

    public function getChildrenProperty()
    {
        return auth()->user()->family->childProfiles()->get();
    }

    public function createChild()
    {
        $this->validate([
            'pseudonym' => ['required', 'string', 'max:100'],
            'birth_year' => ['required', 'integer', 'min:1900', 'max:' . now()->year],
        ]);

        auth()->user()->family->childProfiles()->create([
            'pseudonym' => $this->pseudonym,
            'birth_year' => $this->birth_year,
            'content_level' => 'strict',
            'messenger_enabled' => true,
        ]);

        $this->reset(['pseudonym', 'birth_year', 'showCreateModal']);

        flux()->toast(text: __('Child profile created successfully.'), variant: 'success');
    }

    public function deleteChild($id)
    {
        $child = auth()->user()->family->childProfiles()->findOrFail($id);
        $child->delete();

        flux()->toast(text: __('Child profile deleted.'), variant: 'warning');
    }
};
?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <flux:heading size="xl">{{ __('Children Management') }}</flux:heading>
        <flux:button wire:click="$set('showCreateModal', true)" variant="primary" icon="plus">
            {{ __('Add Child') }}
        </flux:button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($this->children as $child)
            <div wire:key="{{ $child->id }}" class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl overflow-hidden shadow-sm">
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <flux:avatar src="https://ui-avatars.com/api/?name={{ urlencode($child->pseudonym) }}&color=7F9CF5&background=EBF4FF" size="xl" />
                        <div>
                            <flux:heading size="lg">{{ $child->pseudonym }}</flux:heading>
                            <flux:text size="sm">{{ __('Born in :year', ['year' => $child->birth_year]) }}</flux:text>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm">
                            <flux:text variant="subtle">{{ __('Content Level:') }}</flux:text>
                            <flux:badge size="sm" color="{{ $child->content_level === 'strict' ? 'green' : 'orange' }}">
                                {{ ucfirst($child->content_level) }}
                            </flux:badge>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <flux:text variant="subtle">{{ __('Messenger:') }}</flux:text>
                            <flux:text font="medium">{{ $child->messenger_enabled ? __('Enabled') : __('Disabled') }}</flux:text>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center space-x-2">
                        <flux:button href="{{ route('parent.children.settings', $child) }}" variant="ghost" size="sm" class="flex-1">
                            {{ __('Settings') }}
                        </flux:button>
                        <flux:button href="{{ route('parent.children.activity', $child) }}" variant="ghost" size="sm" class="flex-1">
                            {{ __('Activity') }}
                        </flux:button>
                        <flux:button wire:click="deleteChild('{{ $child->id }}')" wire:confirm="{{ __('Are you sure you want to delete this profile?') }}" variant="ghost" size="sm" icon="trash" square />
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <flux:modal wire:model="showCreateModal" class="max-w-md">
        <flux:heading>{{ __('Add a New Child') }}</flux:heading>
        <flux:text class="mb-6">{{ __('Create a secure sandbox profile for your child.') }}</flux:text>

        <form wire:submit="createChild" class="space-y-4">
            <flux:field>
                <flux:label>{{ __('Pseudonym') }}</flux:label>
                <flux:input wire:model="pseudonym" placeholder="{{ __('e.g., Little Explorer') }}" />
                <flux:error name="pseudonym" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Birth Year') }}</flux:label>
                <flux:input type="number" wire:model="birth_year" />
                <flux:error name="birth_year" />
            </flux:field>

            <div class="flex items-center justify-end space-x-2">
                <flux:button wire:click="$set('showCreateModal', false)" variant="ghost">{{ __('Cancel') }}</flux:button>
                <flux:button type="submit" variant="primary">{{ __('Create Profile') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
