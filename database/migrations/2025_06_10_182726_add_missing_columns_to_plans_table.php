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
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'max_drivers')) {
                $table->integer('max_drivers')->nullable()->after('n_docs');
            }
            if (!Schema::hasColumn('plans', 'max_vehicles')) {
                $table->integer('max_vehicles')->nullable()->after('max_drivers');
            }
            if (!Schema::hasColumn('plans', 'taxes_ids')) {
                $table->json('taxes_ids')->nullable()->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['max_drivers', 'max_vehicles', 'taxes_ids']);
        });
    }
};
