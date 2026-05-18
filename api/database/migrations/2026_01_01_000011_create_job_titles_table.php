<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_titles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title_name', 200);
            $table->string('title_code', 50)->unique();
            $table->uuid('job_family_id')->nullable();
            $table->uuid('job_grade_id')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign('job_family_id')->references('id')->on('job_families');
            $table->foreign('job_grade_id')->references('id')->on('job_grades');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_titles');
    }
};