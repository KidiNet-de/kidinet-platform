<?php

use App\Models\ChildProfile;
use App\Models\ApprovedYoutubeChannel;
use Livewire\Component;

new class extends Component
{
    public ChildProfile $activeChild;
    public $channels = [];
    public $selectedChannelId = null;
    public $currentVideoId = null;
    public $currentVideoTitle = '';

    public function mount(ChildProfile $activeChild)
    {
        $this->activeChild = $activeChild;
        $this->loadChannels();
    }

    public function loadChannels()
    {
        $this->channels = $this->activeChild->approvedYoutubeChannels()->get();
    }

    public function selectChannel($channelId)
    {
        $this->selectedChannelId = $channelId;
        $this->currentVideoId = null; // Reset player
    }

    public function watchVideo($videoId, $title = 'Unknown Video')
    {
        $this->currentVideoId = $videoId;
        $this->currentVideoTitle = $title;

        $this->activeChild->activityLogs()->create([
            'activity_type' => 'youtube_watch',
            'metadata' => [
                'video_id' => $videoId,
                'title' => $title,
                'channel_id' => $this->selectedChannelId
            ],
        ]);
    }

    public function resetView()
    {
        $this->selectedChannelId = null;
        $this->currentVideoId = null;
    }
};
?>

<div class="h-full flex flex-col space-y-6">
    @if(!$selectedChannelId)
        <!-- Channel Selection Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 p-4">
            @foreach($channels as $channel)
                <button wire:click="selectChannel('{{ $channel->channel_id }}')" class="group flex flex-col items-center space-y-4 p-8 bg-white dark:bg-zinc-900 rounded-[3rem] shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 border-4 border-transparent hover:border-red-400">
                    <div class="bg-red-100 dark:bg-red-900/30 w-24 h-24 rounded-full flex items-center justify-center shadow-inner group-hover:bg-red-500 group-hover:text-white transition-colors text-red-600">
                        <flux:icon icon="play" size="xl" />
                    </div>
                    <flux:heading size="lg" class="text-center group-hover:text-red-600 transition truncate w-full">{{ $channel->channel_name }}</flux:heading>
                    <flux:badge color="red" size="sm" class="uppercase tracking-widest">{{ __('Safe Channel') }}</flux:badge>
                </button>
            @endforeach

            @if($channels->isEmpty())
                <div class="col-span-full p-20 bg-zinc-100 dark:bg-zinc-800/50 rounded-[3rem] border-4 border-dashed border-zinc-200 dark:border-zinc-700 text-center">
                    <flux:icon icon="video-camera" size="xl" class="mx-auto mb-6 text-zinc-300" />
                    <flux:heading size="xl">{{ __('No Videos Yet!') }}</flux:heading>
                    <flux:text class="mt-4 max-w-md mx-auto">{{ __('Ask your parents to approve some YouTube channels for you to watch.') }}</flux:text>
                </div>
            @endif
        </div>
    @else
        <!-- Back Button & Header -->
        <div class="flex items-center justify-between px-4">
            <div class="flex items-center space-x-4">
                <button wire:click="resetView" class="p-3 rounded-2xl bg-white dark:bg-zinc-900 shadow-md hover:bg-zinc-100 dark:hover:bg-zinc-800 transition">
                    <flux:icon icon="arrow-left" size="sm" />
                </button>
                @php $activeChannel = $channels->where('channel_id', $selectedChannelId)->first(); @endphp
                <flux:heading size="xl">{{ $activeChannel->channel_name }}</flux:heading>
            </div>
            <flux:badge color="red" icon="check-circle">{{ __('Verified safe content') }}</flux:badge>
        </div>

        @if($currentVideoId)
            <!-- Video Player -->
            <div class="flex-1 flex flex-col space-y-4 px-4 pb-4">
                <div class="flex-1 bg-black rounded-[3rem] overflow-hidden shadow-2xl relative aspect-video">
                    <iframe 
                        class="absolute inset-0 w-full h-full"
                        src="https://www.youtube.com/embed/{{ $currentVideoId }}?autoplay=1&rel=0&modestbranding=1" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen
                    ></iframe>
                </div>
                <div class="flex items-center justify-between p-6 bg-white dark:bg-zinc-900 rounded-3xl shadow-lg border border-zinc-200 dark:border-zinc-800">
                    <flux:heading size="lg">{{ $currentVideoTitle }}</flux:heading>
                    <button wire:click="$set('currentVideoId', null)" class="text-zinc-500 hover:text-red-500 transition">
                        <flux:icon icon="x-mark" />
                    </button>
                </div>
            </div>
        @else
            <!-- Video Grid (Simulated for Demo) -->
            <div class="flex-1 overflow-y-auto p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach(range(1, 6) as $i)
                        <button wire:click="watchVideo('example-vid-{{ $i }}', '{{ __('Safe Video :num', ['num' => $i]) }}')" class="group text-left space-y-3">
                            <div class="aspect-video bg-zinc-200 dark:bg-zinc-800 rounded-3xl overflow-hidden relative shadow-md group-hover:shadow-xl group-hover:scale-[1.02] transition-all border-4 border-transparent group-hover:border-red-400">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                                    <div class="bg-red-600 text-white p-4 rounded-full shadow-lg">
                                        <flux:icon icon="play" size="lg" />
                                    </div>
                                </div>
                                <div class="absolute bottom-3 right-3 bg-black/60 text-white text-[10px] px-2 py-1 rounded-lg">10:00</div>
                            </div>
                            <div class="px-2">
                                <flux:heading size="sm" class="group-hover:text-red-600 transition">{{ __('Safe Video :num', ['num' => $i]) }}</flux:heading>
                                <flux:text size="xs" variant="subtle">{{ __('Added recently') }}</flux:text>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
