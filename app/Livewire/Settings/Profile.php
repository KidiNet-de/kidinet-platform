<?php

namespace App\Livewire\Settings;

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Profile settings')]
class Profile extends Component
{
    use ProfileValidationRules, WithFileUploads;

    public string $name = '';

    public string $email = '';

    public $avatar_type;

    public $avatar_icon;

    public $avatar_image;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->avatar_type = $user->avatar_type ?? 'initials';
        $this->avatar_icon = $user->avatar_icon;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate(array_merge($this->profileRules($user->id), [
            'avatar_type' => ['required', Rule::in(['initials', 'icon', 'image'])],
            'avatar_icon' => ['nullable', 'string'],
            'avatar_image' => ['nullable', 'image', 'max:1024'],
        ]));

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'avatar_type' => $validated['avatar_type'],
            'avatar_icon' => $validated['avatar_icon'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($this->avatar_image) {
            $user->clearMediaCollection('avatar');
            $user->addMedia($this->avatar_image)->toMediaCollection('avatar');
        }

        flux()->toast(variant: 'success', text: __('Profile updated.'));
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        flux()->toast(text: __('A new verification link has been sent to your email address.'));
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }

    #[Computed]
    public function avatarIcons(): array
    {
        return [
            'user', 'identification', 'star', 'heart', 'moon', 'sun', 'cloud', 'fire', 'bolt',
            'academic-cap', 'beaker', 'briefcase', 'camera', 'gift', 'globe-alt', 'home',
            'key', 'light-bulb', 'map', 'microphone', 'musical-note', 'paint-brush',
            'puzzle-piece', 'rocket-launch', 'shopping-bag', 'trophy',
        ];
    }

    public function render()
    {
        return <<<'HTML'
        <section class="w-full">
            <div class="mb-6">
                <flux:heading size="lg" :item-id="$this->getId()">{{ __('Profile Information') }}</flux:heading>
                <flux:subheading>{{ __("Update your account's profile information and email address.") }}</flux:subheading>
            </div>

            <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">
                <div class="flex items-center space-x-6">
                     <x-kidi-avatar :model="Auth::user()" size="xl" />
                     
                     <div class="flex-1 space-y-4">
                        <flux:field>
                            <flux:label>{{ __('Avatar Type') }}</flux:label>
                            <flux:radio.group wire:model.live="avatar_type" variant="cards" class="grid grid-cols-3 gap-4">
                                <flux:radio value="initials" label="{{ __('Initials') }}" />
                                <flux:radio value="icon" label="{{ __('Icon') }}" />
                                <flux:radio value="image" label="{{ __('Photo') }}" />
                            </flux:radio.group>
                        </flux:field>
                     </div>
                </div>

                @if($avatar_type === 'icon')
                    <div class="grid grid-cols-6 sm:grid-cols-10 gap-2 p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl">
                        @foreach($this->avatarIcons as $iconName)
                            <button 
                                type="button"
                                wire:click="$set('avatar_icon', '{{ $iconName }}')"
                                @class([
                                    'p-2 rounded-lg flex items-center justify-center transition-colors',
                                    'bg-indigo-500 text-white shadow-md' => $avatar_icon === $iconName,
                                    'hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400' => $avatar_icon !== $iconName,
                                ])
                            >
                                <flux:icon :icon="$iconName" />
                            </button>
                        @endforeach
                    </div>
                    <flux:error name="avatar_icon" />
                @endif

                @if($avatar_type === 'image')
                    <flux:field>
                        <flux:label>{{ __('Upload Photo') }}</flux:label>
                        <flux:input type="file" wire:model="avatar_image" accept="image/*" />
                        <flux:error name="avatar_image" />
                        
                        @if ($avatar_image && method_exists($avatar_image, 'temporaryUrl'))
                            <div class="mt-4">
                                <img src="{{ $avatar_image->temporaryUrl() }}" class="size-20 rounded-full object-cover border-2 border-indigo-500 shadow-sm">
                            </div>
                        @endif
                    </flux:field>
                @endif

                <flux:field>
                    <flux:label>{{ __('Name') }}</flux:label>
                    <flux:input wire:model="name" type="text" name="name" required autofocus autocomplete="name" />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Email') }}</flux:label>
                    <flux:input wire:model="email" type="email" name="email" required autocomplete="username" />
                    <flux:error name="email" />

                    @if ($this->hasUnverifiedEmail)
                        <div class="mt-2">
                            <flux:text size="sm">
                                {{ __('Your email address is unverified.') }}

                                <flux:button wire:click="resendVerificationNotification" variant="link" class="px-0 py-0 text-sm">
                                    {{ __('Click here to re-send the verification email.') }}
                                </flux:button>
                            </flux:text>

                            @if (session('status') === 'verification-link-sent')
                                <flux:text size="sm" class="mt-2 font-medium text-green-600 dark:text-green-400">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </flux:text>
                            @endif
                        </div>
                    @endif
                </flux:field>

                <div class="flex items-center gap-4">
                    <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
                </div>
            </form>
        </section>
        HTML;
    }
}
