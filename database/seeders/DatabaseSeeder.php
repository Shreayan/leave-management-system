<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Order matters — FKs and the ledger depend on earlier rows:
     *   departments + leave types -> employees/users + opening ALLOCATION ledger
     *   -> historical leave requests + DEDUCTION ledger for the approved one.
     */
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            LeaveTypeSeeder::class,
            EmployeeSeeder::class,
            LeaveRequestSeeder::class,
        ]);
    }
}
