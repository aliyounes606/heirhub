<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FreelancerResource extends JsonResource
{
    /**
     * Transforms a FreelancerProfile model into a structured API response.
     * Expects the profile to have user, user.skills, and reviews loaded.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'bio' => $this->bio,
            'hourly_rate' => $this->hourly_rate,
            'avatar' => $this->avatar,
            'phone' => $this->phone,
            'availability' => $this->availability,
            'rating_display' => $this->rating_display,
            'portfolio_links' => $this->portfolio_links,
            'user' => new UserResource($this->whenLoaded('user')),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}
