<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class FilterProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['nullable', 'in:open,in_progress,closed'],
            'min_budget' => ['nullable', 'numeric'],
            'max_budget' => ['nullable', 'numeric'],
            'tag' => ['nullable', 'string']
        ];
    }
}