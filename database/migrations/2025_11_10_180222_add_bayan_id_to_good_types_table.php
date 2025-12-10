<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('good_types', function (Blueprint $table) {
            if (!Schema::hasColumn('good_types', 'bayan_id')) {
                $table->integer('bayan_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('good_types', 'parent_id')) {
                $table->foreignId('parent_id')->nullable()->constrained('good_types')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('good_types', function (Blueprint $table) {
            if (Schema::hasColumn('good_types', 'bayan_id')) {
                $table->dropColumn('bayan_id');
            }
        });
    }
};
