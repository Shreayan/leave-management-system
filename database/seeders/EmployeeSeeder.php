<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Resolve department ids by name so we don't hardcode auto-increment values.
        $dept = DB::table('departments')->pluck('id', 'name');

        // One manager + five staff. The manager is also an employee (users.employee_id is a
        // required unique FK), distinguished only by role = MANAGER.
        $people = [
            ['code' => 'EMP001', 'name' => 'admin', 'email' => 'admin@admin.com', 'dept' => 'Engineering', 'doj' => '2021-03-15', 'role' => 'MANAGER'],
            ['code' => 'EMP002', 'name' => 'Diya Kapoor', 'email' => 'diya.kapoor@company.test', 'dept' => 'Engineering', 'doj' => '2022-06-01', 'role' => 'EMPLOYEE'],
            ['code' => 'EMP003', 'name' => 'Rohan Verma', 'email' => 'rohan.verma@company.test', 'dept' => 'Sales', 'doj' => '2022-09-12', 'role' => 'EMPLOYEE'],
            ['code' => 'EMP004', 'name' => 'Sneha Iyer', 'email' => 'sneha.iyer@company.test', 'dept' => 'Finance', 'doj' => '2023-01-20', 'role' => 'EMPLOYEE'],
            ['code' => 'EMP005', 'name' => 'Kabir Nair', 'email' => 'kabir.nair@company.test', 'dept' => 'Human Resources', 'doj' => '2023-04-05', 'role' => 'EMPLOYEE'],
            ['code' => 'EMP006', 'name' => 'Ananya Reddy', 'email' => 'ananya.reddy@company.test', 'dept' => 'Sales', 'doj' => '2024-02-10', 'role' => 'EMPLOYEE'],
        ];

        // Active leave types drive the opening balance: one ALLOCATION row per type per employee.
        $leaveTypes = DB::table('leave_types')->where('is_active', true)->get();

        foreach ($people as $p) {
            $employeeId = DB::table('employees')->insertGetId([
                'employee_code' => $p['code'],
                'full_name' => $p['name'],
                'email' => $p['email'],
                'department_id' => $dept[$p['dept']],
                'date_of_joining' => $p['doj'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Matching login account. Plaintext for all seed logins is "password".
            // must_change_password = true so they are forced to reset on first login.
            DB::table('users')->insert([
                'employee_id' => $employeeId,
                'email' => $p['email'],
                'password_hash' => Hash::make('password'),
                'role' => $p['role'],
                'must_change_password' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Opening balance = ledger only. Without these ALLOCATION rows the employee's
            // derived balance would be zero. delta = the type's annual_allocation.
            foreach ($leaveTypes as $type) {
                DB::table('leave_transactions')->insert([
                    'employee_id' => $employeeId,
                    'leave_type_id' => $type->id,
                    'leave_request_id' => null, // opening grant has no originating request
                    'delta' => $type->annual_allocation,
                    'txn_type' => 'ALLOCATION',
                    'note' => 'Opening balance for ' . $type->name,
                    'created_at' => $now,
                ]);
            }
        }
    }
}
