<?php

namespace App\Http\Requests\Bid;

use Illuminate\Foundation\Http\FormRequest;

class AcceptBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // middleware Ensures ownership
    }

    public function rules(): array
    {
        return [
            'bid_id' => ['required', 'exists:bids,id']
        ];
    }
}