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
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('organization_id')
            ->nullable()
            ->after('id')
            ->constrained()
            ->nullOnDelete();

        $table->enum('role', ['owner', 'staff'])
            ->default('owner')
            ->after('email');  // or wherever you like
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropConstrainedForeignId('organization_id');
        $table->dropColumn('role');
    });
}

};
