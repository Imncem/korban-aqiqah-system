<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();

            // 🔹 Organization that owns this livestock (masjid/NGO)
            $table->foreignId('organization_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // 🔹 Ibadah type: korban / aqiqah
            $table->string('ibadah_type');  // e.g. 'korban', 'aqiqah'

            // 🔹 Basic animal info
            $table->string('type');         // cow, goat, buffalo
            $table->string('tag_label');    // e.g. Lembu 1
            $table->integer('weight_kg')->nullable();
            $table->integer('age_months')->nullable();
            $table->integer('total_slots')->default(1);

            // 🔹 Pricing
            $table->decimal('price_full', 10, 2)->nullable();
            $table->decimal('price_per_slot', 10, 2)->nullable();

            // 🔹 Status (open / closed / completed etc.)
            $table->string('status')->default('open');

            // 🔹 New ERD fields (optional but we already added them in the model)
            $table->foreignId('owner_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('livestock_type_id')
                ->nullable()
                ->constrained('livestock_types')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
