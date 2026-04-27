<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProjectCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => ProjectResource::collection($this->collection),
            'meta' => [
                'count' => $this->count(),
            ]
        ];
    }
}