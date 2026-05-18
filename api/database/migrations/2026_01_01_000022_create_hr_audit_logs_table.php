<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->nullable();
            $table->string('action', 100);
            $table->string('entity_type', 100);
            $table->uuid('entity_id')->nullable();
            $table->jsonb('old_value')->nullable();
            $table->jsonb('new_value')->nullable();
            $table->string('change_reason', 255)->nullable();
            $table->string('ip_address', 50)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('session_id', 100)->nullable();
            $table->string('request_id', 100)->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });

        Schema::create('index_hr_audit_logs_entity', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->index(['entity_type', 'entity_id'], 'idx_audit_logs_entity');
            $table->index('user_id', 'idx_audit_logs_user');
            $table->index('created_at', 'idx_audit_logs_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_audit_logs');
        Schema::dropIfExists('index_hr_audit_logs_entity');
    }
};