<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            // Add the new columns required by the seeder
            if (!Schema::hasColumn('plans', 'discount_percentage')) {
                $table->decimal('discount_percentage', 5, 2)->nullable()->after('lifetime_price');
            }
            if (!Schema::hasColumn('plans', 'validity_days')) {
                $table->integer('validity_days')->nullable()->after('discount_percentage');
            }
            if (!Schema::hasColumn('plans', 'price_per_document')) {
                $table->decimal('price_per_document', 10, 2)->nullable()->after('validity_days');
            }
            if (!Schema::hasColumn('plans', 'is_enterprise')) {
                $table->boolean('is_enterprise')->default(false)->after('price_per_document');
            }

            // Ensure existing columns are present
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

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn([
                'discount_percentage',
                'validity_days',
                'price_per_document',
                'is_enterprise',
                'max_drivers',
                'max_vehicles',
                'taxes_ids'
            ]);
        });
    }
};
