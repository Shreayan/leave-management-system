<?php

namespace App\Http\Requests\Employee;

use App\Http\Requests\ApiFormRequest;

class CreateEmployeeRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'employee_code'   => ['required', 'string', 'max:20'],
            'full_name'       => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email'],
            'department_id'   => ['required', 'integer', 'exists:departments,id'],
            'date_of_joining' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }
}
