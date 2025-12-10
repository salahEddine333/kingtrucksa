<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('good_types', function (Blueprint $table) {
            $table->string('name_en', 200)->nullable()->after('id');
            $table->string('name_ar', 200)->nullable()->after('name_en');
            $table->string('name_hi', 200)->nullable()->after('name_ar');
            $table->string('name_fa', 200)->nullable()->after('name_hi');
            $table->string('name_ur', 200)->nullable()->after('name_fa');
        });
    }

    public function down(): void
    {
        Schema::table('good_types', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_ar', 'name_hi', 'name_fa', 'name_ur']);
        });
    }
};
