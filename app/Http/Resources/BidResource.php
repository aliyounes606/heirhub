<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BidResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'freelancer_id' => $this->freelancer_id,
            'amount' => $this->amount,
            'cover_letter' => $this->cover_letter,
            'delivery_days' => $this->delivery_days,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'freelancer' => new UserResource($this->whenLoaded('freelancer')),
            'project' => new ProjectResource($this->whenLoaded('project')),
            'attachments' => AttachmentResource::collection($this->whenLoaded('attachments')),
        ];
    }
}
