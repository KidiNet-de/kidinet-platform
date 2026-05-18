<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildProfileResource extends JsonResource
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
            'pseudonym' => $this->pseudonym,
            'birth_year' => $this->birth_year,
            'content_level' => $this->content_level,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'family' => new FamilyResource($this->whenLoaded('family')),
        ];
    }
}
