<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('position_code', 50)->unique();
            $table->string('position_title', 200);
            $table->uuid('job_function_id')->nullable();
            $table->uuid('job_family_id')->nullable();
            $table->uuid('job_grade_id')->nullable();
            $table->string('position_level', 20)->nullable();
            $table->string('position_type', 50)->nullable();
            $table->text('description')->nullable();
            $table->text('responsibilities')->nullable();
            $table->text('requirements')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('head_count')->default(1);
            $table->date('effective_date')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->uuid('created_by')->nullable();
            $table->timestampTz('updated_at')->useCurrent();
            $table->uuid('updated_by')->nullable();

            $table->foreign('job_function_id')->references('id')->on('job_functions');
            $table->foreign('job_family_id')->references('id')->on('job_families');
            $table->foreign('job_grade_id')->references('id')->on('job_grades');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};