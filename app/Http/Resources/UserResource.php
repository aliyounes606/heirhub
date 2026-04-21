<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Only expose safe, necessary user fields.
     * Prevents leaking password hash, remember_token, etc.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'role' => $this->role,
            'join_date' => $this->join_date,
            'profile' => new FreelancerResource($this->whenLoaded('profile')),
            'skills' => \App\Http\Resources\SkillResource::collection($this->whenLoaded('skills')),
            'rating' => $this->whenNotNull($this->profile_reviews_avg_rating),
        ];
    }
}
