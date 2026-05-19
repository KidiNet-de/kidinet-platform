<?php

use App\Models\ChildProfile;
use Livewire\Component;

new class extends Component
{
    public ChildProfile $child;

    public function mount(ChildProfile $child)
    {
        $this->child = $child;
    }

    public function getLogsProperty()
    {
        return $this->child->activityLogs()
            ->latest()
            ->paginate(20);
    }
};
?>

<div class="space-y-6">
    <flux:heading size="xl">{{ __('Activity Log for :name', ['name' => $child->pseudonym]) }}</flux:heading>

    <div class="space-y-4">
        @foreach($this->logs as $log)
            <div wire:key="{{ $log->id }}" class="p-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg flex items-start space-x-4">
                <div class="mt-1">
                    @if(in_array($log->activity_type, ['web_visit', 'browse_site']))
                        <flux:icon icon="globe-alt" class="text-blue-500" />
                    @elseif($log->activity_type === 'browse_blocked')
                        <flux:icon icon="lock-closed" class="text-red-500" />
                    @elseif($log->activity_type === 'search')
                        <flux:icon icon="magnifying-glass" class="text-indigo-500" />
                    @elseif($log->activity_type === 'ai_chat')
                        <flux:icon icon="sparkles" class="text-purple-500" />
                    @elseif($log->activity_type === 'youtube_watch')
                    @else
                        <flux:icon icon="finger-print" class="text-zinc-500" />
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <flux:text font="semibold">{{ ucfirst(str_replace('_', ' ', $log->activity_type)) }}</flux:text>
                        <flux:text size="xs" variant="subtle">{{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('H:i:s') }})</flux:text>
                    </div>
                    
                    <div class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                        @if(in_array($log->activity_type, ['web_visit', 'browse_site']))
                            <p>{{ __('Visited:') }} <span class="font-mono text-indigo-600 dark:text-indigo-400">{{ $log->metadata['url'] ?? 'Unknown' }}</span></p>
                            @if(isset($log->metadata['title']))
                                <p class="text-xs italic">{{ $log->metadata['title'] }}</p>
                            @endif
                        @elseif($log->activity_type === 'browse_blocked')
                            <p class="text-red-600 dark:text-red-400 font-medium">{{ __('Blocked attempt to visit:') }} <span class="font-mono">{{ $log->metadata['url'] ?? 'Unknown' }}</span></p>
                        @elseif($log->activity_type === 'search')
                            <p>{{ __('Searched for:') }} <span class="font-bold italic">"{{ $log->metadata['query'] ?? '...' }}"</span></p>
                        @elseif($log->activity_type === 'ai_chat')
                            <p>{{ __('Message to AI:') }} <span class="font-medium">"{{ $log->metadata['message'] ?? '...' }}"</span></p>
                        @elseif($log->activity_type === 'youtube_watch')
                             <p>{{ __('Watched Video ID:') }} <span class="font-mono">{{ $log->metadata['video_id'] ?? 'Unknown' }}</span></p>
                            @if(isset($log->metadata['duration']))
                                <p class="text-xs">{{ __('Duration: :min minutes', ['min' => round($log->metadata['duration'] / 60)]) }}</p>
                            @endif
                        @else
                            <pre class="text-xs overflow-auto">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $this->logs->links() }}
    </div>
</div>
