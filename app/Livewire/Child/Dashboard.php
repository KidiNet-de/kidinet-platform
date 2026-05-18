<?php

namespace App\Livewire\Child;

use App\Models\ChildProfile;
use App\Models\ParentCode;
use Livewire\Component;

class Dashboard extends Component
{
    public $activeChild;

    public $parentCode = '';

    public $isUnlocked = false;

    public $error = '';

    public $currentApp = 'home'; // Default app

    protected $queryString = ['currentApp' => ['as' => 'app']];

    public function mount()
    {
        $childId = session('active_child_id');
        if (! $childId) {
            return redirect()->route('child.login');
        }

        $this->activeChild = ChildProfile::with('applications')->findOrFail($childId);

        // Handle direct redirect from Social to Messenger
        if (request()->has('app')) {
            $this->currentApp = request()->get('app');
        }
    }

    public function switchApp($appSlug)
    {
        $this->currentApp = $appSlug;
    }

    public function verifyParentCode()
    {
        $code = ParentCode::where('family_id', $this->activeChild->family_id)
            ->where('code', $this->parentCode)
            ->where('expires_at', '>', now())
            ->where('is_used', false)
            ->first();

        if ($code) {
            $code->update(['is_used' => true]);
            $this->isUnlocked = true;
            $this->parentCode = '';
            $this->error = '';
            flux()->toast(text: __('Sandbox unlocked for this session.'), variant: 'success');
        } else {
            $this->error = __('Invalid or expired code.');
        }
    }

    public function logout()
    {
        session()->forget('active_child_id');

        return redirect()->route('child.login');
    }

    public function render()
    {
        return view('livewire.child.dashboard')
            ->layout('layouts.child-native');
    }
}
