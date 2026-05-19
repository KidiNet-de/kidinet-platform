<?php

use App\Models\ChildProfile;
use Livewire\Component;
use Illuminate\Validation\Rule;

new class extends Component
{
    public ChildProfile $child;

    public $pseudonym;
    public $birth_year;
    public $content_level;
    public $messenger_enabled;
    public $new_password;
    public $active_apps = [];

    public function mount(ChildProfile $child)
    {
        $this->child = $child;
        $this->pseudonym = $child->pseudonym;
        $this->birth_year = $child->birth_year;
        $this->content_level = $child->content_level;
        $this->messenger_enabled = $child->messenger_enabled;
        $this->active_apps = $child->applications()->pluck('application_id')->toArray();
    }

    public function save()
    {
        $this->validate([
            'pseudonym' => ['required', 'string', 'max:100'],
            'birth_year' => ['required', 'integer', 'min:1900', 'max:' . now()->year],
            'content_level' => ['required', Rule::in(['strict', 'moderate', 'custom'])],
            'messenger_enabled' => ['boolean'],
            'new_password' => ['nullable', 'string', 'min:4'],
        ]);

        $data = [
            'pseudonym' => $this->pseudonym,
            'birth_year' => $this->birth_year,
            'content_level' => $this->content_level,
            'messenger_enabled' => $this->messenger_enabled,
        ];

        if ($this->new_password) {
            $data['password'] = $this->new_password;
        }

        $this->child->update($data);

        // Sync Applications
        $this->child->applications()->sync($this->active_apps);

        flux()->toast(text: __('Settings updated successfully.'), variant: 'success');
    }

    public function getAvailableAppsProperty()
    {
        return \App\Models\Application::where('is_active', true)->get();
    }
};
?>

<div class="space-y-8">
    <flux:heading size="xl">{{ __('Access Settings for :name', ['name' => $child->pseudonym]) }}</flux:heading>

    <flux:tabs variant="pills">
        <flux:tab name="basic" icon="adjustments-horizontal" checked>{{ __('Basic Settings') }}</flux:tab>
        <flux:tab name="web" icon="globe-alt">{{ __('Web Allowlist') }}</flux:tab>
        <flux:tab name="youtube" icon="play-circle">{{ __('YouTube') }}</flux:tab>
        <flux:tab name="apps" icon="puzzle-piece">{{ __('Applications') }}</flux:tab>

        <flux:panel name="basic" class="mt-8">
            <form wire:submit="save" class="space-y-6 max-w-2xl">
                <flux:field>
                    <flux:label>{{ __('Pseudonym') }}</flux:label>
                    <flux:input wire:model="pseudonym" />
                    <flux:error name="pseudonym" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Birth Year') }}</flux:label>
                    <flux:input type="number" wire:model="birth_year" />
                    <flux:error name="birth_year" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Content Filtering Level') }}</flux:label>
                    <flux:select wire:model="content_level">
                        <flux:select.option value="strict">{{ __('Strict (Allowlist only)') }}</flux:select.option>
                        <flux:select.option value="moderate">{{ __('Moderate (Filtered search)') }}</flux:select.option>
                        <flux:select.option value="custom">{{ __('Custom (Manual overrides)') }}</flux:select.option>
                    </flux:select>
                    <flux:error name="content_level" />
                </flux:field>

                <flux:separator />

                <div class="space-y-4">
                    <flux:heading size="lg">{{ __('Features & Permissions') }}</flux:heading>
                    
                    <flux:field variant="inline">
                        <flux:switch wire:model="messenger_enabled" />
                        <flux:label>{{ __('Enable Messenger') }}</flux:label>
                        <flux:description>{{ __('Allow the child to chat with other children in the family.') }}</flux:description>
                    </flux:field>
                </div>

                <flux:separator />

                <div class="space-y-4">
                    <flux:heading size="lg">{{ __('Child Authentication') }}</flux:heading>
                    <flux:text size="sm">{{ __('Set an optional password if you want the child to be able to log in manually on shared devices.') }}</flux:text>
                    
                    <flux:field>
                        <flux:label>{{ __('New Child Password') }}</flux:label>
                        <flux:input type="password" wire:model="new_password" placeholder="{{ __('Leave blank to keep current') }}" />
                        <flux:error name="new_password" />
                    </flux:field>
                </div>

                <div class="flex items-center space-x-4">
                    <flux:button type="submit" variant="primary">{{ __('Save Basic Settings') }}</flux:button>
                </div>
            </form>
        </flux:panel>

        <flux:panel name="web" class="mt-8">
            <livewire:parent.children.allowlists />
        </flux:panel>

        <flux:panel name="youtube" class="mt-8">
            <livewire:parent.children.youtube-approved :child="$child" />
        </flux:panel>

        <flux:panel name="apps" class="mt-8">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Activated Applications') }}</flux:heading>
                    <flux:text size="sm">{{ __('Enable specialized modules for this child profile.') }}</flux:text>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($this->availableApps as $app)
                        <div wire:key="app-{{ $app->id }}" class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl bg-white dark:bg-zinc-900 shadow-sm flex items-start space-x-4">
                            <div class="bg-indigo-100 dark:bg-indigo-900/30 p-2 rounded-lg text-indigo-600">
                                <flux:icon :icon="$app->icon" />
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <flux:heading size="sm">{{ $app->name }}</flux:heading>
                                    <flux:checkbox wire:model="active_apps" :value="$app->id" />
                                </div>
                                <flux:text size="xs" variant="subtle" class="mt-1">{{ $app->description }}</flux:text>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center space-x-4 pt-4">
                    <flux:button wire:click="save" variant="primary">{{ __('Save App Settings') }}</flux:button>
                </div>
            </div>
        </flux:panel>
    </flux:tabs>
</div>
