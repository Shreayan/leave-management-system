<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveRequest;

class DashboardService
{
    /**
     * Aggregate counts for the manager dashboard, fetched in one method with
     * separate aggregate queries (cheap COUNTs on indexed columns).
     * Throws nothing.
     */
    public function getSummary(): array
    {
        return [
            'total_employees'     => Employee::active()->count(),
            'pending_requests'    => LeaveRequest::pending()->count(),
            'approved_requests'   => LeaveRequest::approved()->count(),
            'rejected_requests'   => LeaveRequest::rejected()->count(),
            'cancelled_requests'  => LeaveRequest::cancelled()->count(),
            'requests_this_month' => LeaveRequest::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];
    }
}
