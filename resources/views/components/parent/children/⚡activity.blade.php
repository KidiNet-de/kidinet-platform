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
                    @if($log->activity_type === 'web_visit')
                        <flux:icon icon="globe-alt" class="text-blue-500" />
                    @elseif($log->activity_type === 'youtube_watch')
                        <flux:icon icon="play-circle" class="text-red-500" />
                    @else
                        <flux:icon icon="finger-print" class="text-zinc-500" />
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <flux:text font="semibold">{{ ucfirst(str_replace('_', ' ', $log->activity_type)) }}</flux:text>
                        <flux:text size="xs" variant="subtle">{{ $log->created_at->diffForHumans() }}</flux:text>
                    </div>
                    
                    <div class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                        @if($log->activity_type === 'web_visit')
                            <p>{{ __('Visited:') }} <span class="font-mono">{{ $log->metadata['url'] ?? 'Unknown' }}</span></p>
                            @if(isset($log->metadata['title']))
                                <p class="text-xs italic">{{ $log->metadata['title'] }}</p>
                            @endif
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
