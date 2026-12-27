<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TripEnquiryRequest extends FormRequest
{
    protected $errorBag = 'trip';

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'travel_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'travellers' => ['required', 'integer', 'between:1,30'],
            'accommodation' => ['required', 'string', 'max:120'],
            'places' => ['nullable', 'string', 'max:300'],
            'requests' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return url()->previous().'#plan';
    }
}
