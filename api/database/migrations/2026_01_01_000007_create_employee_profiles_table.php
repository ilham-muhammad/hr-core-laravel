<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('employee_id');
            $table->string('personal_email', 255)->nullable();
            $table->string('work_email', 255)->nullable();
            $table->string('phone_mobile', 50)->nullable();
            $table->string('phone_home', 50)->nullable();
            $table->string('phone_work', 50)->nullable();
            $table->string('emergency_contact_name', 200)->nullable();
            $table->string('emergency_contact_phone', 50)->nullable();
            $table->string('emergency_contact_relationship', 50)->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->integer('height_cm')->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('driving_license_number', 50)->nullable();
            $table->date('driving_license_expiry')->nullable();
            $table->text('profile_image_url')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_profiles');
    }
};