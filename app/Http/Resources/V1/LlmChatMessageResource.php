<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LlmChatMessageResource extends JsonResource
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
            'session_id' => $this->session_id,
            'sender_type' => $this->sender_type,
            'content' => $this->content,
            'flagged_by_mod' => $this->flagged_by_mod,
            'created_at' => $this->created_at,
        ];
    }
}
