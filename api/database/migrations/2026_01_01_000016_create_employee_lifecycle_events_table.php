<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_lifecycle_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('employee_id');
            $table->string('event_type', 50);
            $table->date('event_date');
            $table->text('previous_value')->nullable();
            $table->text('new_value')->nullable();
            $table->string('change_reason', 255)->nullable();
            $table->uuid('approver_employee_id')->nullable();
            $table->date('approved_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 50)->default('draft');
            $table->timestampTz('created_at')->useCurrent();
            $table->uuid('created_by')->nullable();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('approver_employee_id')->references('id')->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_lifecycle_events');
    }
};