<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FreelancerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'name' => $this->user->full_name,
            'hourly_rate' => $this->hourly_rate,
            'availability' => $this->availability,
            'verified' => $this->is_verified,
        ];
    }
}