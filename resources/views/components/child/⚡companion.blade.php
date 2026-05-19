<?php

use App\Models\ChildProfile;
use App\Models\LlmChatSession;
use App\Models\LlmChatMessage;
use Livewire\Component;

new class extends Component
{
    public ChildProfile $activeChild;
    public $activeSession = null;
    public $messageText = '';
    public $isTyping = false;

    public function mount(ChildProfile $activeChild)
    {
        $this->activeChild = $activeChild;
        $this->loadOrCreateSession();
    }

    public function loadOrCreateSession()
    {
        $this->activeSession = $this->activeChild->llmChatSessions()
            ->with(['messages' => fn($q) => $q->oldest()])
            ->latest()
            ->first();

        if (!$this->activeSession) {
            $this->activeSession = $this->activeChild->llmChatSessions()->create();
            $this->sendInitialMessage();
        }
    }

    protected function sendInitialMessage()
    {
        $this->activeSession->messages()->create([
            'sender_type' => 'ai',
            'content' => __("Hi :name! I'm your KidiCompanion. I'm here to help you learn, play, and explore safely. What's on your mind today?", ['name' => $this->activeChild->pseudonym]),
        ]);
        
        $this->activeSession->load('messages');
    }

    public function sendMessage()
    {
        if (empty(trim($this->messageText))) return;

        // Save Child Message
        $this->activeSession->messages()->create([
            'sender_type' => 'child',
            'content' => $this->messageText,
        ]);

        $this->activeChild->activityLogs()->create([
            'activity_type' => 'ai_chat',
            'metadata' => ['message' => $this->messageText],
        ]);

        $this->messageText = '';
        $this->isTyping = true;
        $this->activeSession->load('messages');

        // Simulate AI Response after a short delay
        $this->dispatch('simulate-ai-response');
    }

    #[On('simulate-ai-response')]
    public function generateAiResponse()
    {
        sleep(1); // Small delay
        
        $responses = [
            __("That sounds like fun! Tell me more about it."),
            __("I'm happy to help you with that. What else would you like to know?"),
            __("You're very curious! Learning is like a big adventure, isn't it?"),
            __("I'm always here for you. Is there anything special you'd like to do today?"),
            __("That's a great question! Let's find out together."),
        ];

        $this->activeSession->messages()->create([
            'sender_type' => 'ai',
            'content' => $responses[array_rand($responses)],
        ]);

        $this->isTyping = false;
        $this->activeSession->load('messages');
    }

    public function clearChat()
    {
        $this->activeSession = $this->activeChild->llmChatSessions()->create();
        $this->sendInitialMessage();
    }
};
?>

<div class="flex flex-col h-full bg-white dark:bg-zinc-950 rounded-[3rem] overflow-hidden shadow-2xl border-4 border-indigo-100 dark:border-zinc-800">
    <!-- Header -->
    <div class="p-6 bg-gradient-to-r from-indigo-500 to-purple-600 text-white flex items-center justify-between shadow-lg">
        <div class="flex items-center space-x-4">
            <div class="bg-white/20 p-3 rounded-2xl backdrop-blur-md">
                <flux:icon icon="sparkles" size="lg" />
            </div>
            <div>
                <flux:heading size="xl" class="text-white">{{ __('KidiCompanion') }}</flux:heading>
                <flux:text class="text-white/80 text-xs uppercase tracking-widest font-semibold">{{ __('Your Safe AI Friend') }}</flux:text>
            </div>
        </div>
        <flux:button wire:click="clearChat" variant="ghost" icon="trash" size="sm" class="text-white/70 hover:text-white hover:bg-white/10">{{ __('Reset Chat') }}</flux:button>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 overflow-y-auto p-8 space-y-6 flex flex-col-reverse scroll-smooth">
        <div class="flex flex-col space-y-6">
            @foreach($activeSession->messages as $message)
                <div @class([
                    'flex w-full',
                    'justify-end' => $message->sender_type === 'child',
                    'justify-start' => $message->sender_type === 'ai',
                ])>
                    <div @class([
                        'max-w-[80%] rounded-[2rem] px-6 py-4 shadow-sm relative',
                        'bg-indigo-600 text-white rounded-br-none' => $message->sender_type === 'child',
                        'bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 rounded-bl-none border border-zinc-200 dark:border-zinc-700' => $message->sender_type === 'ai',
                    ])>
                        @if($message->sender_type === 'ai')
                             <div class="absolute -left-12 bottom-0 bg-purple-100 dark:bg-purple-900/30 p-2 rounded-xl text-purple-600">
                                <flux:icon icon="sparkles" size="sm" />
                             </div>
                        @endif
                        
                        <p class="text-base leading-relaxed">{{ $message->content }}</p>
                        <p class="text-[10px] mt-2 opacity-50 text-right">{{ $message->created_at->format('H:i') }}</p>
                    </div>
                </div>
            @endforeach

            @if($isTyping)
                <div class="flex justify-start">
                    <div class="bg-zinc-100 dark:bg-zinc-800 rounded-[2rem] px-6 py-4 rounded-bl-none animate-pulse flex space-x-2">
                        <div class="size-2 bg-zinc-400 rounded-full"></div>
                        <div class="size-2 bg-zinc-400 rounded-full animate-bounce delay-75"></div>
                        <div class="size-2 bg-zinc-400 rounded-full animate-bounce delay-150"></div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Input Area -->
    <div class="p-6 bg-zinc-50 dark:bg-zinc-900/50 border-t border-zinc-200 dark:border-zinc-800">
        <form wire:submit="sendMessage" class="flex space-x-4 max-w-4xl mx-auto">
            <div class="flex-1">
                <flux:input 
                    wire:model="messageText" 
                    placeholder="{{ __('Ask me anything...') }}" 
                    class="!rounded-2xl !py-4 shadow-inner"
                    size="lg"
                    icon="chat-bubble-bottom-center-text"
                />
            </div>
            <flux:button type="submit" variant="primary" size="lg" class="rounded-2xl px-8 shadow-xl" icon="paper-airplane">
                {{ __('Ask') }}
            </flux:button>
        </form>
        <p class="text-center text-[10px] text-zinc-400 mt-4">{{ __('KidiCompanion uses safe AI to help you learn. Conversations are logged for your parents.') }}</p>
    </div>
</div>
