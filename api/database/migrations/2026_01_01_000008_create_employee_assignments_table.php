<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('employee_id');
            $table->uuid('org_unit_id');
            $table->uuid('position_id')->nullable();
            $table->uuid('job_title_id')->nullable();
            $table->uuid('job_grade_id')->nullable();
            $table->string('employment_type', 50)->default('full_time');
            $table->string('assignment_type', 50)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->uuid('manager_employee_id')->nullable();
            $table->string('status', 50)->default('active');
            $table->timestampTz('created_at')->useCurrent();
            $table->uuid('created_by')->nullable();
            $table->timestampTz('updated_at')->useCurrent();
            $table->uuid('updated_by')->nullable();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('org_unit_id')->references('id')->on('org_units');
            $table->foreign('position_id')->references('id')->on('positions');
            $table->foreign('job_title_id')->references('id')->on('job_titles');
            $table->foreign('job_grade_id')->references('id')->on('job_grades');
            $table->foreign('manager_employee_id')->references('id')->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_assignments');
    }
};