<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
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
            'title' => $this->title,
            'budget' => $this->formatted_budget,
            'status' => $this->status,
            'time_left' => $this->time_left,
            'client' => new UserResource($this->whenLoaded('client')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'bids_count' => $this->bids_count ?? 0,
            'average_rating' => $this->reviews_avg_rating ?? 0,
        ];
    }
}
