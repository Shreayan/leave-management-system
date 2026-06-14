<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveRequestSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Lookups by stable business keys so we never depend on auto-increment ids.
        $emp        = DB::table('employees')->pluck('id', 'employee_code');
        $annualId   = DB::table('leave_types')->where('code', 'ANNUAL')->value('id');
        $sickId     = DB::table('leave_types')->where('code', 'SICK')->value('id');
        // The approving manager's USER id (decided_by references users, not employees).
        $managerEmployeeId = $emp['EMP001'];
        $managerUserId     = DB::table('users')->where('employee_id', $managerEmployeeId)->value('id');

        // 1 & 2: PENDING — no decision, no ledger impact.
        DB::table('leave_requests')->insert([
            'employee_id'      => $emp['EMP002'],
            'leave_type_id'    => $annualId,
            'start_date'       => '2026-06-22',
            'end_date'         => '2026-06-24',
            'days_count'       => 3,
            'reason'           => 'Family function out of town.',
            'status'           => 'PENDING',
            'decided_by'       => null,
            'decided_at'       => null,
            'decision_comment' => null,
            'created_at'       => $now,
        ]);

        DB::table('leave_requests')->insert([
            'employee_id'      => $emp['EMP003'],
            'leave_type_id'    => $sickId,
            'start_date'       => '2026-06-15',
            'end_date'         => '2026-06-16',
            'days_count'       => 2,
            'reason'           => 'Recovering from a fever.',
            'status'           => 'PENDING',
            'decided_by'       => null,
            'decided_at'       => null,
            'decision_comment' => null,
            'created_at'       => $now,
        ]);

        // 3: APPROVED — decided by the manager AND a matching DEDUCTION ledger row.
        // The pair (status=APPROVED + DEDUCTION row) is what consumes balance.
        $approvedDays   = 5;
        $approvedReqId  = DB::table('leave_requests')->insertGetId([
            'employee_id'      => $emp['EMP004'],
            'leave_type_id'    => $annualId,
            'start_date'       => '2026-05-04',
            'end_date'         => '2026-05-08',
            'days_count'       => $approvedDays,
            'reason'           => 'Pre-booked holiday.',
            'status'           => 'APPROVED',
            'decided_by'       => $managerUserId,
            'decided_at'       => '2026-04-28 10:30:00',
            'decision_comment' => 'Approved — coverage arranged.',
            'created_at'       => '2026-04-25 09:00:00',
        ]);

        DB::table('leave_transactions')->insert([
            'employee_id'      => $emp['EMP004'],
            'leave_type_id'    => $annualId,
            'leave_request_id' => $approvedReqId,
            'delta'            => -$approvedDays, // negative: consumes balance
            'txn_type'         => 'DEDUCTION',
            'note'             => 'Approved leave #' . $approvedReqId,
            'created_at'       => '2026-04-28 10:30:00',
        ]);

        // 4: REJECTED — decision recorded with a comment, but NO ledger row (balance untouched).
        DB::table('leave_requests')->insert([
            'employee_id'      => $emp['EMP005'],
            'leave_type_id'    => $annualId,
            'start_date'       => '2026-07-01',
            'end_date'         => '2026-07-04',
            'days_count'       => 4,
            'reason'           => 'Personal travel.',
            'status'           => 'REJECTED',
            'decided_by'       => $managerUserId,
            'decided_at'       => '2026-06-10 14:15:00',
            'decision_comment' => 'Insufficient team coverage during that period.',
            'created_at'       => '2026-06-08 11:00:00',
        ]);
    }
}
