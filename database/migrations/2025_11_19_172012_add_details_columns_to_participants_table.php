<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            // Only add if they don't already exist
            if (!Schema::hasColumn('participants', 'name')) {
                $table->string('name')->after('organization_id');
            }

            if (!Schema::hasColumn('participants', 'phone')) {
                $table->string('phone')->nullable()->after('name');
            }

            if (!Schema::hasColumn('participants', 'email')) {
                $table->string('email')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('participants', 'notes')) {
                $table->text('notes')->nullable()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            if (Schema::hasColumn('participants', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('participants', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('participants', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('participants', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
