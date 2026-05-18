<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_change_request_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('change_request_id');
            $table->string('field_name', 100);
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->string('change_reason', 255)->nullable();
            $table->string('change_category', 50)->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->foreign('change_request_id')->references('id')->on('hr_change_requests')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_change_request_items');
    }
};