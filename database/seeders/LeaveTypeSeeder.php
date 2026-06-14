<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('leave_types')->insert([
            // Annual & Sick carry allocations; Unpaid is unlimited-by-policy so it grants 0 balance.
            ['code' => 'ANNUAL', 'name' => 'Annual Leave', 'annual_allocation' => 20, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'SICK', 'name' => 'Sick Leave', 'annual_allocation' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'UNPAID', 'name' => 'Unpaid Leave', 'annual_allocation' => 15, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
