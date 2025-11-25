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
    Schema::create('participants', function (Blueprint $table) {
        $table->id(); // big integer, matches foreignId
        $table->foreignId('organization_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('full_name');
        $table->string('ic_number')->nullable();
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('participants');
}

};
