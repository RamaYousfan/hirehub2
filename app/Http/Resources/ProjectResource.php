<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'budget' => $this->budget,
            'budget_type' => $this->budget_type,
            'client' => $this->client?->full_name,
            'tags' => $this->tags->pluck('name'),
            'created_at' => $this->created_at,
        ];
    }
}