<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('org_units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('unit_code', 50)->unique();
            $table->string('unit_name', 200);
            $table->string('unit_short_name', 100)->nullable();
            $table->string('unit_type', 50);
            $table->text('description')->nullable();
            $table->uuid('parent_unit_id')->nullable();
            $table->uuid('head_employee_id')->nullable();
            $table->string('cost_center', 50)->nullable();
            $table->string('business_segment', 100)->nullable();
            $table->string('status', 50)->default('active');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->nullable();
            $table->date('effective_date')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->uuid('created_by')->nullable();
            $table->timestampTz('updated_at')->useCurrent();
            $table->uuid('updated_by')->nullable();

            $table->foreign('parent_unit_id')->references('id')->on('org_units')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('org_units');
    }
};