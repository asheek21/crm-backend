<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'billTo'   => ['required', 'exists:bill_tos,id'],
            'shipTo'   => ['required', 'exists:ship_tos,id'],
            'invoiceId'   => ['required', 'string', 'max:255'],
            'bankDetails' => ['required', 'array'],
            'taxPercentage'          => ['required', 'numeric', 'min:0'],
            'invoiceDate' => ['required', 'date'],

            // Optional embedded items
            'items'                 => ['nullable', 'array'],
            'items.*.item'          => ['required_with:items', 'string', 'max:255'],
            'items.*.quantity'           => ['required_with:items', 'integer', 'min:1'],
            'items.*.rate'          => ['required_with:items', 'numeric', 'min:0'],
            'items.*.amount'        => ['required_with:items', 'numeric', 'min:0'],
        ];
    }
}
