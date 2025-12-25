<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

class ApiRequest extends FormRequest
{
    public function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator ,response()->json([
            'success' => false,

            'message' => 'Validation errors',

            'errors' => $validator->errors(),

        ], 422));

    }
}
