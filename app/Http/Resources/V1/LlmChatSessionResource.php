<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LlmChatSessionResource extends JsonResource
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
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'messages' => LlmChatMessageResource::collection($this->whenLoaded('messages')),
        ];
    }
}
