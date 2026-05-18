<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_change_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('request_number', 50)->unique();
            $table->string('request_type', 50);
            $table->uuid('employee_id');
            $table->uuid('current_org_unit_id')->nullable();
            $table->uuid('target_org_unit_id')->nullable();
            $table->uuid('current_position_id')->nullable();
            $table->uuid('target_position_id')->nullable();
            $table->date('effective_date')->nullable();
            $table->string('request_status', 50)->default('draft');
            $table->uuid('submitted_by');
            $table->timestampTz('submitted_at')->nullable();
            $table->uuid('reviewed_by')->nullable();
            $table->timestampTz('reviewed_at')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->timestampTz('approved_at')->nullable();
            $table->uuid('rejected_by')->nullable();
            $table->timestampTz('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('current_org_unit_id')->references('id')->on('org_units');
            $table->foreign('target_org_unit_id')->references('id')->on('org_units');
            $table->foreign('current_position_id')->references('id')->on('positions');
            $table->foreign('target_position_id')->references('id')->on('positions');
            $table->foreign('submitted_by')->references('id')->on('users');
            $table->foreign('reviewed_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users');
            $table->foreign('rejected_by')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_change_requests');
    }
};