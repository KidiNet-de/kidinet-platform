<?php

use App\Models\ChildProfile;
use App\Models\Conversation;
use App\Models\Message;
use Livewire\Component;

new class extends Component
{
    public ChildProfile $activeChild; // The logged-in child
    public $conversations = [];
    public $activeConversation = null;
    public $messageText = '';
    public $otherChildren = [];

    public function mount(ChildProfile $activeChild)
    {
        $this->activeChild = $activeChild;
        $this->loadOtherChildren();
        $this->loadConversations();

        if (session()->has('active_conversation_id')) {
            $this->selectConversation(session()->pull('active_conversation_id'));
        }
    }

    public function loadOtherChildren()
    {
        $this->otherChildren = $this->activeChild->family->childProfiles()
            ->where('id', '!=', $this->activeChild->id)
            ->where('messenger_enabled', true)
            ->get();
    }

    public function loadConversations()
    {
        $this->conversations = $this->activeChild->conversations()
            ->with(['participants', 'messages' => fn($q) => $q->latest()->limit(1)])
            ->get();
    }

    public function startConversation($otherChildId)
    {
        // Check if conversation already exists
        $existing = $this->activeChild->conversations()
            ->whereHas('participants', fn($q) => $q->where('child_profile_id', $otherChildId))
            ->first();

        if ($existing) {
            $this->selectConversation($existing->id);
            return;
        }

        // Create new
        $conversation = $this->activeChild->family->conversations()->create();
        $conversation->participants()->attach([$this->activeChild->id, $otherChildId]);

        $this->loadConversations();
        $this->selectConversation($conversation->id);
    }

    public function selectConversation($id)
    {
        $this->activeConversation = Conversation::with(['participants', 'messages.sender'])->findOrFail($id);
        $this->messageText = '';
        
        // Mark as read
        $this->activeConversation->messages()
            ->where('sender_id', '!=', $this->activeChild->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function sendMessage()
    {
        if (!$this->activeConversation || empty(trim($this->messageText))) return;

        $this->activeConversation->messages()->create([
            'sender_id' => $this->activeChild->id,
            'content' => $this->messageText,
        ]);

        $this->messageText = '';
        $this->selectConversation($this->activeConversation->id);
    }

    public function pollMessages()
    {
        if ($this->activeConversation) {
            $this->selectConversation($this->activeConversation->id);
        }
        $this->loadConversations();
    }
};
?>

<div class="flex h-[600px] border border-zinc-200 dark:border-zinc-800 rounded-xl overflow-hidden bg-white dark:bg-zinc-950 shadow-lg" wire:poll.10s="pollMessages">
    <!-- Sidebar -->
    <div class="w-64 border-r border-zinc-200 dark:border-zinc-800 flex flex-col bg-zinc-50 dark:bg-zinc-900">
        <div class="p-4 border-b border-zinc-200 dark:border-zinc-800">
            <flux:heading size="lg">{{ __('Messenger') }}</flux:heading>
        </div>

        <div class="flex-1 overflow-y-auto">
            <div class="p-4 space-y-4">
                <flux:text size="xs" font="semibold" variant="subtle" class="uppercase tracking-wider">{{ __('Your Siblings') }}</flux:text>
                <div class="space-y-2">
                    @foreach($otherChildren as $sibling)
                        <button wire:click="startConversation('{{ $sibling->id }}')" class="w-full flex items-center space-x-3 p-2 rounded-lg hover:bg-zinc-200 dark:hover:bg-zinc-800 transition">
                            <x-kidi-avatar :model="$sibling" size="sm" />
                            <flux:text size="sm" font="medium">{{ $sibling->pseudonym }}</flux:text>
                        </button>
                    @endforeach
                </div>

                <flux:separator />

                <flux:text size="xs" font="semibold" variant="subtle" class="uppercase tracking-wider">{{ __('Recent Chats') }}</flux:text>
                <div class="space-y-2">
                    @foreach($conversations as $conv)
                        @php $otherParticipant = $conv->participants->where('id', '!=', $activeChild->id)->first(); @endphp
                        <button wire:click="selectConversation('{{ $conv->id }}')" class="w-full flex items-center space-x-3 p-2 rounded-lg transition {{ $activeConversation && $activeConversation->id === $conv->id ? 'bg-indigo-100 dark:bg-indigo-900/30 ring-1 ring-indigo-500' : 'hover:bg-zinc-200 dark:hover:bg-zinc-800' }}">
                            @if($otherParticipant)
                                <x-kidi-avatar :model="$otherParticipant" size="sm" />
                            @else
                                <flux:avatar initials="?" size="sm" />
                            @endif
                            <div class="flex-1 text-left min-w-0">
                                <flux:text size="sm" font="medium" class="truncate">{{ $otherParticipant->pseudonym ?? __('Unknown Child') }}</flux:text>
                                @if($conv->messages->first())
                                    <flux:text size="xs" variant="subtle" class="truncate">{{ $conv->messages->first()->content }}</flux:text>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col bg-white dark:bg-zinc-950">
        @if($activeConversation)
            @php $otherParticipant = $activeConversation->participants->where('id', '!=', $activeChild->id)->first(); @endphp
            <div class="p-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center space-x-4 bg-zinc-50 dark:bg-zinc-900">
                @if($otherParticipant)
                    <x-kidi-avatar :model="$otherParticipant" size="sm" />
                @else
                    <flux:avatar initials="?" size="sm" />
                @endif
                <flux:heading>{{ $otherParticipant->pseudonym ?? __('Unknown Child') }}</flux:heading>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-4 flex flex-col-reverse">
                <div class="space-y-4">
                    @foreach($activeConversation->messages->sortBy('created_at') as $message)
                        <div class="flex {{ $message->sender_id === $activeChild->id ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[70%] rounded-2xl px-4 py-2 {{ $message->sender_id === $activeChild->id ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 rounded-bl-none' }}">
                                <p class="text-sm">{{ $message->content }}</p>
                                <p class="text-[10px] mt-1 opacity-70 text-right">{{ $message->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                <form wire:submit="sendMessage" class="flex space-x-2">
                    <flux:input wire:model="messageText" placeholder="{{ __('Type a message...') }}" class="flex-1" />
                    <flux:button type="submit" variant="primary" icon="paper-airplane" square />
                </form>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center p-8 text-center bg-zinc-50 dark:bg-zinc-900/30">
                <div class="w-16 h-16 bg-indigo-100 dark:bg-indigo-900/30 rounded-full flex items-center justify-center mb-4">
                    <flux:icon icon="chat-bubble-left-right" class="text-indigo-600" />
                </div>
                <flux:heading size="lg">{{ __('Start Chatting!') }}</flux:heading>
                <flux:text variant="subtle" class="max-w-xs mx-auto">{{ __('Pick a sibling from the list on the left to start a conversation.') }}</flux:text>
            </div>
        @endif
    </div>
</div>
