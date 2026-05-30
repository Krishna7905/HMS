<?php

// database/migrations/2025_xx_xx_create_beds_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->string('bed_number')->unique();
            $table->string('ward_type');
            $table->unsignedBigInteger('patient_id')->nullable()->unique();
            $table->timestamps();

            $table->foreign('patient_id')
                  ->references('id')->on('patients')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beds');
    }
};
