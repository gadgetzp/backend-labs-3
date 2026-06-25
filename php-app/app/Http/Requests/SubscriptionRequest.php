<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service' => 'required|string|min:2|max:255',
            'topic' => 'required|string|min:2|max:255',
            'payload' => 'nullable|array',
            'expired_at' => 'nullable|date',
        ];
    }
}
