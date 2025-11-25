<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('animal_id')->constrained()->cascadeOnDelete();
        $table->foreignId('participant_id')->constrained()->cascadeOnDelete();

        $table->enum('booking_type', ['full_animal', 'share']);   // 1 ekor atau 1 bahagian
        $table->enum('ibadah_type', ['korban', 'aqiqah']);        // ibadah untuk orang ini
        $table->unsignedTinyInteger('shares_booked')->default(1); // 1–7 (full cow = 7)
        $table->unsignedInteger('amount')->nullable();            // in sen
        $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');

        $table->timestamps();
    });
}

};
