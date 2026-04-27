<?php

namespace App\Http\Requests\Freelancer;

use Illuminate\Foundation\Http\FormRequest;

class FilterFreelancerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'skill' => ['nullable', 'string'],
            'min_rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'availability' => ['nullable', 'in:available,busy,unavailable']
        ];
    }
}