<?php

namespace App\Livewire\Parent\Children;

use App\Models\ChildProfile;
use Livewire\Component;

class YoutubeApproved extends Component
{
    public ChildProfile $child;

    public $channelId = '';

    public $channelName = '';

    public function mount(ChildProfile $child)
    {
        $this->child = $child;
    }

    public function getChannelsProperty()
    {
        return $this->child->approvedYoutubeChannels()->latest()->get();
    }

    public function addChannel()
    {
        $this->validate([
            'channelId' => ['required', 'string', 'max:100', 'unique:approved_youtube_channels,channel_id,NULL,id,child_profile_id,'.$this->child->id],
            'channelName' => ['required', 'string', 'max:255'],
        ]);

        $this->child->approvedYoutubeChannels()->create([
            'channel_id' => $this->channelId,
            'channel_name' => $this->channelName,
        ]);

        $this->reset(['channelId', 'channelName']);

        flux()->toast(text: __('YouTube channel approved for :name.', ['name' => $this->child->pseudonym]), variant: 'success');
    }

    public function removeChannel($id)
    {
        $channel = $this->child->approvedYoutubeChannels()->findOrFail($id);
        $channel->delete();

        flux()->toast(text: __('Channel approval revoked.'), variant: 'warning');
    }

    public function render()
    {
        return view('livewire.parent.children.youtube-approved');
    }
}
