<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('employee_number', 50)->unique();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('preferred_name', 100)->nullable();
            $table->string('national_id', 50)->nullable();
            $table->char('gender', 1)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('marital_status', 20)->nullable();
            $table->string('nationality', 50)->nullable();
            $table->string('ethnic_group', 50)->nullable();
            $table->string('birth_country', 50)->nullable();
            $table->string('birth_city', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('hire_date')->nullable();
            $table->date('termination_date')->nullable();
            $table->string('termination_reason', 255)->nullable();
            $table->string('current_status', 50)->default('active');
            $table->uuid('user_id')->nullable();
            $table->string('employment_type', 50)->nullable();
            $table->string('employment_status', 50)->nullable();
            $table->string('corporate_email', 255)->nullable();
            $table->uuid('active_assignment_id')->nullable();
            $table->string('source_system', 50)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->uuid('created_by')->nullable();
            $table->timestampTz('updated_at')->useCurrent();
            $table->uuid('updated_by')->nullable();
            $table->softDeletesTz();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};