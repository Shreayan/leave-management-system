<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->restrictOnDelete();
            $table->foreignId('leave_type_id')->constrained('leave_types')->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('days_count'); // calculated by the app at submission time
            $table->text('reason')->nullable();
            $table->string('status')->default('PENDING'); // PENDING / APPROVED / REJECTED/ CANCELLED
            // The manager (a user) who decided. Nullable: PENDING requests have no decider yet.
            // restrictOnDelete: users are soft-deleted, hard deletes blocked.
            $table->foreignId('decided_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('decided_at')->nullable();
            $table->text('decision_comment')->nullable();
            $table->dateTime('created_at')->nullable();
            // NOTE: ERD lists only created_at (no updated_at), so timestamps() is intentionally
            // not used here. created_at is written explicitly by the app/seeders.

            // Indexes requested: filtering pending/approved/rejected per employee, and globally by status.
            $table->index(['employee_id', 'status']);
            $table->index('status');
        });

        // CHECK constraints. Laravel's schema builder has no portable, native check()
        // for arbitrary expressions, so they are added with raw SQL. Enforced by MySQL 8.0.16+.
        //   1. end_date must not precede start_date.
        //   2. a leave request must span at least one day.
        DB::statement('ALTER TABLE leave_requests ADD CONSTRAINT chk_leave_requests_date_order CHECK (end_date >= start_date)');
        DB::statement('ALTER TABLE leave_requests ADD CONSTRAINT chk_leave_requests_days_positive CHECK (days_count > 0)');
    }

    public function down(): void
    {
        // Dropping the table removes its CHECK constraints with it.
        Schema::dropIfExists('leave_requests');
    }
};
