<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|min:10',
            'description' => 'sometimes|min:50',
            'budget' => 'sometimes|numeric|min:1',
            'budget_type' => 'sometimes|in:fixed,hourly',
            'deadline' => 'sometimes|date|after:today',
        ];
    }
}

