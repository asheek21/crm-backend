<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipToRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'max:255'],
            'address_line_1'  => ['nullable', 'string', 'max:255'],
            'address_line_2'  => ['nullable', 'string', 'max:255'],
            'ctr'             => ['nullable', 'string', 'max:255'],
            'boe'             => ['nullable', 'string', 'max:255'],
            'state'           => ['nullable', 'string', 'max:255'],
            'country'         => ['nullable', 'string', 'max:255'],
            'pin'             => ['nullable', 'string', 'max:20'],
        ];
    }
}
