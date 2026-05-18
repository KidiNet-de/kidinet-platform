<?php

namespace App\Livewire\Child;

use App\Models\ChildProfile;
use App\Models\Family;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Login extends Component
{
    public $familyId;

    public $selectedChildId = null;

    public $password = '';

    public $error = '';

    public function mount()
    {
        // In a real native app, familyId would come from hardware token/config
        // For the web demo, we might pull it from the authenticated guardian or a session
        if (auth()->check()) {
            $this->familyId = auth()->user()->family_id;
        } else {
            $this->familyId = session('kidine_family_id');
        }
    }

    public function getFamilyProperty()
    {
        return Family::find($this->familyId);
    }

    public function selectChild($id)
    {
        $this->selectedChildId = $id;
        $this->password = '';
        $this->error = '';

        $child = ChildProfile::find($id);
        if (! $child->password) {
            $this->login();
        }
    }

    public function login()
    {
        $child = ChildProfile::findOrFail($this->selectedChildId);

        if ($child->password && ! Hash::check($this->password, $child->password)) {
            $this->error = __('Incorrect password.');

            return;
        }

        session(['active_child_id' => $child->id]);

        return redirect()->route('child.dashboard');
    }

    public function render()
    {
        return view('livewire.child.login', [
            'children' => $this->family ? $this->family->childProfiles : [],
        ])->layout('layouts.child-native');
    }
}
