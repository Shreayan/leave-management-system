<?php

namespace App\Http\Requests\LeaveRequest;

use App\Http\Requests\ApiFormRequest;

class RejectLeaveRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'comment' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }
}
