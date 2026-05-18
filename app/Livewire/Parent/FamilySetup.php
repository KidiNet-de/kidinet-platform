<?php

namespace App\Livewire\Parent;

use Livewire\Component;

class FamilySetup extends Component
{
    public $name = '';

    public function createFamily()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255', 'min:3'],
        ]);

        $family = auth()->user()->family()->create([
            'name' => $this->name,
        ]);

        auth()->user()->update([
            'family_id' => $family->id,
        ]);

        flux()->toast(text: __('Family created successfully! Welcome to KidiNet.'), variant: 'success');

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.parent.family-setup');
    }
}
