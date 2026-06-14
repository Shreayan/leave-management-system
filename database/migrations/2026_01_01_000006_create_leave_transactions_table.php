<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Append-only ledger. Balances are DERIVED by summing `delta` per (employee, leave_type);
     * they are never stored on employees. ALLOCATION rows add balance (opening grants),
     * DEDUCTION rows subtract it (approved leave).
     */
    public function up(): void
    {
        Schema::create('leave_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->restrictOnDelete();
            $table->foreignId('leave_type_id')->constrained('leave_types')->restrictOnDelete();
            // Nullable: ALLOCATION (opening balance) rows have no originating request.
            // nullOnDelete: if a request row is ever hard-deleted, keep the ledger entry but null the link.
            $table->foreignId('leave_request_id')->nullable()->constrained('leave_requests')->nullOnDelete();
            $table->integer('delta'); // signed: positive = grant (ALLOCATION), negative = consume (DEDUCTION)
            $table->string('txn_type'); // ALLOCATION, DEDUCTION, REVERSAL, ADJUSTMENT
            $table->string('note')->nullable();
            $table->dateTime('created_at')->nullable();
            // NOTE: ERD lists only created_at (no updated_at), so timestamps() is intentionally not used.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_transactions');
    }
};
