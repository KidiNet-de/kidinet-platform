<?php

use App\Models\ParentCode;
use Livewire\Component;
use Illuminate\Support\Str;

new class extends Component
{
    public $codes = [];

    public function mount()
    {
        $this->loadCodes();
    }

    public function loadCodes()
    {
        $this->codes = auth()->user()->family->parentCodes()
            ->where('expires_at', '>', now())
            ->where('is_used', false)
            ->latest()
            ->get();
    }

    public function generateCode()
    {
        $code = Str::upper(Str::random(6));

        auth()->user()->family->parentCodes()->create([
            'user_id' => auth()->id(),
            'code' => $code,
            'expires_at' => now()->addMinutes(30),
        ]);

        $this->loadCodes();
        
        flux()->toast(
            text: __('Parent code generated successfully: :code', ['code' => $code]),
            variant: 'success'
        );
    }

    public function revokeCode($id)
    {
        $code = auth()->user()->family->parentCodes()->findOrFail($id);
        $code->delete();
        $this->loadCodes();

        flux()->toast(text: __('Code revoked.'), variant: 'warning');
    }
};
?>

<div class="space-y-6">
    <flux:heading size="xl">{{ __('Parent Access Codes') }}</flux:heading>
    <flux:text>{{ __('Generate temporary codes to unlock settings or bypass restrictions in the child sandbox.') }}</flux:text>

    <div class="flex items-center space-x-4">
        <flux:button wire:click="generateCode" variant="primary" icon="key">
            {{ __('Generate New Code') }}
        </flux:button>
    </div>

    <div class="space-y-4">
        @forelse($codes as $code)
            <div wire:key="{{ $code->id }}" class="flex items-center justify-between p-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg shadow-sm">
                <div>
                    <div class="text-2xl font-mono font-bold text-indigo-600 tracking-widest">{{ $code->code }}</div>
                    <flux:text size="sm" class="mt-1">
                        {{ __('Expires in :minutes minutes', ['minutes' => $code->expires_at->diffInMinutes(now())]) }}
                    </flux:text>
                </div>
                <flux:button wire:click="revokeCode('{{ $code->id }}')" variant="ghost" icon="trash" size="sm" square />
            </div>
        @empty
            <div class="p-8 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-lg">
                <flux:text variant="subtle">{{ __('No active codes. Generate one to get started.') }}</flux:text>
            </div>
        @endforelse
    </div>
</div>
