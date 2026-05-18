<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_families', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('family_name', 200);
            $table->string('family_code', 50)->unique();
            $table->uuid('job_function_id')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign('job_function_id')->references('id')->on('job_functions');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_families');
    }
};