<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    // Disable updated_at, as the table only manages created_at.
    public const UPDATED_AT = null;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'days_count',
        'reason',
        'status',
        'decided_by',
        'decided_at',
        'decision_comment',
        'created_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'days_count' => 'integer',
        'decided_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function scopePending(Builder $query): void
    {
        $query->where('status', 'PENDING');
    }

    public function scopeApproved(Builder $query): void
    {
        $query->where('status', 'APPROVED');
    }

    public function scopeRejected(Builder $query): void
    {
        $query->where('status', 'REJECTED');
    }

    public function scopeCancelled(Builder $query): void
    {
        $query->where('status', 'CANCELLED');
    }
}
