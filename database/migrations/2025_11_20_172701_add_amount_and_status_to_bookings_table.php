<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // how much this participant has paid so far
            $table->decimal('amount_paid', 10, 2)
                  ->default(0)
                  ->after('slots_booked');

            // overall payment status
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])
                  ->default('unpaid')
                  ->after('amount_paid');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['amount_paid', 'payment_status']);
        });
    }
};
