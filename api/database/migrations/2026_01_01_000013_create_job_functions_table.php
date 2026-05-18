<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_functions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('function_name', 200);
            $table->string('function_code', 50)->unique();
            $table->uuid('function_head_id')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign('function_head_id')->references('id')->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_functions');
    }
};