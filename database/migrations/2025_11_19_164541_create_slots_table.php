<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('slots', function (Blueprint $table) {
        $table->id();

        $table->foreignId('livestock_id')
              ->constrained('animals')
              ->cascadeOnDelete();

        $table->unsignedInteger('slot_number')->nullable();

        // buyer / participant details
        $table->string('name')->nullable();
        $table->string('contact')->nullable();
        $table->string('email')->nullable();

        // payment progress
        $table->decimal('accumulated_amount', 10, 2)->default(0);

        $table->string('status')->default('available'); // available|booked|paid|completed

        $table->timestamps();
    });
}



    public function down(): void
    {
        Schema::dropIfExists('slots');
    }
};
