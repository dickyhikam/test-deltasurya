<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price');
            $table->integer('stock')->default(100);
            $table->timestamps();
        });

        Schema::create('examinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users');
            $table->string('patient_name');
            $table->dateTime('examination_time');

            $table->integer('height')->nullable();
            $table->integer('weight')->nullable();
            $table->integer('systole')->nullable();
            $table->integer('diastole')->nullable();
            $table->integer('heart_rate')->nullable();
            $table->integer('respiration_rate')->nullable();
            $table->decimal('body_temp', 4, 1)->nullable();

            $table->text('notes')->nullable();
            $table->string('document_path')->nullable();

            $table->enum('status', ['pending', 'served'])->default('pending');
            $table->timestamps();
        });

        Schema::create('prescription_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_id')->constrained('examinations')->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines');
            $table->integer('quantity');
            $table->integer('price_at_time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_details');
        Schema::dropIfExists('examinations');
        Schema::dropIfExists('medicines');
    }
};
