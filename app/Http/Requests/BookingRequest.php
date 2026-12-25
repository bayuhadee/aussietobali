<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    protected $errorBag = 'booking';

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'package' => ['required', 'string', Rule::in(array_keys(config('aussietobali.packages')))],
            'name' => ['required', 'string', 'max:80'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'guests' => ['required', 'integer', 'between:1,20'],
        ];
    }
}
