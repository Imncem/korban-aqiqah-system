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
    Schema::create('organizations', function (Blueprint $table) {
        $table->id(); // bigIncrements, matches foreignId
        $table->string('name');
        $table->enum('type', ['masjid', 'ngo', 'sekolah', 'persatuan']);
        $table->string('address')->nullable();
        $table->string('contact_name')->nullable();
        $table->string('contact_phone')->nullable();
        $table->string('logo_path')->nullable();
        $table->timestamps();
    });
}

};

