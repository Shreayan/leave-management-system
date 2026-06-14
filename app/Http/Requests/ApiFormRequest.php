<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Base class for all API form requests: authorization is handled by route
 * middleware (not here), and validation failures always return the JSON
 * error envelope instead of a redirect.
 */
abstract class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'error' => [
                    'code'    => 'VALIDATION_ERROR',
                    'message' => 'Validation failed',
                    'fields'  => $validator->errors(),
                ],
            ], 400)
        );
    }
}
