<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Application login accounts (ERD `users` table).
     *
     * Created after `employees` because employee_id is a required FK to employees.
     * The relationship is one-to-zero/one: an employee may have 0 or 1 login,
     * but every login belongs to exactly one employee (hence employee_id is unique).
     *
     * NOTE: column is `password_hash` per the ERD, not Laravel's default `password`.
     * NOTE: `email` is duplicated here and on `employees` per the ERD (denormalized);
     *       both carry a unique constraint.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Unique FK -> one login per employee. restrictOnDelete: soft-delete via is_active,
            // hard deletes must be blocked.
            $table->foreignId('employee_id')->unique()->constrained('employees')->restrictOnDelete();
            $table->string('email')->unique();
            $table->string('password_hash');
            $table->string('role'); // e.g. MANAGER / EMPLOYEE
            $table->boolean('must_change_password')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
