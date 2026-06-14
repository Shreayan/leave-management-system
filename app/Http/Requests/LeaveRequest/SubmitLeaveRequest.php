<?php

namespace App\Http\Requests\LeaveRequest;

use App\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class SubmitLeaveRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            // Only active leave types are selectable; inactive ones 400 here
            // before the service is even called.
            'leave_type_id' => [
                'required',
                'integer',
                Rule::exists('leave_types', 'id')->where('is_active', true),
            ],
            'start_date'    => ['required', 'date_format:Y-m-d'],
            'end_date'      => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'reason'        => ['nullable', 'string', 'max:500'],
        ];
    }
}
