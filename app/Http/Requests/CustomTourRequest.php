<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomTourRequest extends FormRequest
{
    protected $errorBag = 'tour';

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'days' => ['required', 'integer', 'between:1,21'],
            'travellers' => ['required', 'integer', 'between:1,30'],
            'arrival_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['string', Rule::in(array_keys(config('aussietobali.interests')))],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return url()->previous().'#custom-tour';
    }
}
