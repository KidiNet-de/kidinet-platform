<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'family_id' => $this->family_id,
            'name' => $this->name,
            'email' => $this->email,
            'avatar_type' => $this->avatar_type,
            'avatar_icon' => $this->avatar_icon,
            'avatar_url' => $this->avatar_type === 'image' ? $this->getFirstMediaUrl('avatar') : null,
            'vpc_verified_at' => $this->vpc_verified_at,
            'vpc_method' => $this->vpc_method,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
