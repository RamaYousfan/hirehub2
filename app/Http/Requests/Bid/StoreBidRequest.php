<?php

namespace App\Http\Requests\Bid;

use Illuminate\Foundation\Http\FormRequest;

class StoreBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'freelancer';
    }

    public function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'proposal' => ['required', 'string', 'min:20'],
            'amount' => ['required', 'numeric', 'min:1'],
            'delivery_days' => ['required', 'integer', 'min:1']
        ];
    }
}