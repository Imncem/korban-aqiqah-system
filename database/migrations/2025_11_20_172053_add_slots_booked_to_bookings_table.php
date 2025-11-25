<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // add after participant_id for neatness (order doesn’t really matter)
            $table->unsignedInteger('slots_booked')
                  ->default(1)
                  ->after('participant_id');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('slots_booked');
        });
    }
};
