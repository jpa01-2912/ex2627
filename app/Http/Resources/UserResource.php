<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'nom' => "$this->last_name $this->first_name",
            'email' => $this->email,
            'role' => $this->role->name,
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'pivot' => [
                'description' => $this->pivot?->description,
                'status' => $this->pivot?->status,
                'priority' => $this->pivot?->priority,
            ],
        ];
    }
}
