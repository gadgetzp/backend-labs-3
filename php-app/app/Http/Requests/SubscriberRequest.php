<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscriberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subscriberId = $this->route('subscriber');

        return [
            'email' => 'required|email|unique:subscribers,email,' . $subscriberId,
            'name' => 'required|string|min:2|max:255',
            'subscriptions' => 'nullable|array',
            'subscriptions.*' => 'integer|exists:subscriptions,id',
        ];
    }
}
