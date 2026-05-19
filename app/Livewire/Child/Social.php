<?php

namespace App\Livewire\Child;

use App\Models\ChildProfile;
use App\Models\Conversation;
use Livewire\Component;

class Social extends Component
{
    public ChildProfile $activeChild;

    public $search = '';

    public $searchResults = [];

    public function mount(ChildProfile $activeChild)
    {
        $this->activeChild = $activeChild;
    }

    public function updatedSearch()
    {
        if (strlen($this->search) < 3) {
            $this->searchResults = [];

            return;
        }

        // Search for children globally, excluding self and immediate family (those are in messenger)
        // Must have messenger enabled AND social discovery enabled to be found
        $this->searchResults = ChildProfile::where('pseudonym', 'like', "%{$this->search}%")
            ->where('family_id', '!=', $this->activeChild->family_id)
            ->where('messenger_enabled', true)
            ->where('social_discovery_enabled', true)
            ->limit(10)
            ->get();
    }

    public function startExternalConversation($targetChildId)
    {
        // Check if conversation already exists
        $existing = $this->activeChild->conversations()
            ->whereHas('participants', fn ($q) => $q->where('child_profile_id', $targetChildId))
            ->first();

        if ($existing) {
            session(['active_conversation_id' => $existing->id]);
        } else {
            // Note: External conversations might need special handling/tagging, but for now we use the monolith's family system.
            // Actually, SCHEMA says conversations are family-scoped.
            // If we allow "global" contact, we might need a global conversation model or link it differently.
            // Let's assume KidiSocial conversations are special "shared" conversations.

            $conversation = Conversation::create([
                'family_id' => $this->activeChild->family_id, // Primary owner family
            ]);
            $conversation->participants()->attach([$this->activeChild->id, $targetChildId]);
            session(['active_conversation_id' => $conversation->id]);
        }

        return redirect()->route('child.dashboard', ['app' => 'messenger']);
    }

    public function render()
    {
        return view('livewire.child.social');
    }
}
