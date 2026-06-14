<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();         // UK per ERD, e.g. ANNUAL / SICK / UNPAID
            $table->string('name');
            $table->integer('annual_allocation');     // days granted per year; seeds opening ALLOCATION ledger rows
            $table->boolean('is_active')->default(true); // soft-delete flag; hard deletes are blocked via restrictOnDelete
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
