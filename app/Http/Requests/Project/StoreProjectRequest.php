<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\BudgetType;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'client';
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'budget_type' => ['required', 'in:hourly,fixed'],
            'budget' => ['required', 'numeric', 'min:1'],
            'deadline' => ['required', 'date', 'after:today'],
            'tags' => ['array', 'max:5']
        ];
    }
}