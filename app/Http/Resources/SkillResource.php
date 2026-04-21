<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'years_of_experience' => $this->whenPivotLoaded('freelancer_skill', function () {
                return $this->pivot->years_of_experience;
            }),
        ];
    }
}
