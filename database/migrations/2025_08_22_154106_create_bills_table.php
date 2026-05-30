<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->string('ward_type');
            $table->decimal('ward_charge', 10, 2);
            $table->decimal('doctor_fee', 10, 2);
            $table->decimal('medicine_charge', 10, 2);
            $table->decimal('test_charge', 10, 2);
            $table->decimal('other_charge', 10, 2)->nullable();
            $table->string('status')->default('Unpaid');
            $table->decimal('total_amount', 10, 2);
            $table->timestamps();

            // foreign key with patients table
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
