<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApprovedYoutubeChannelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'child_profile_id' => $this->child_profile_id,
            'channel_id' => $this->channel_id,
            'channel_name' => $this->channel_name,
            'created_at' => $this->created_at,
        ];
    }
}
