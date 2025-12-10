<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
      # Add accepted terms and policy version tracking to users table

      1. Modified Tables
        - `users`
          - `accepted_terms_policy_version` (integer nullable, tracks which version user accepted)
          - `terms_policy_accepted_at` (timestamp nullable, when user accepted the terms)

      2. Details
        - Allows tracking of which specific version of terms each user accepted
        - For compliance and audit purposes
        - Can be null for users who registered before this feature
        - Links to terms_policies.version for version tracking
    */

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'accepted_terms_policy_version')) {
                $table->integer('accepted_terms_policy_version')->nullable()->after('phone_verified_at');
            }
            if (!Schema::hasColumn('users', 'terms_policy_accepted_at')) {
                $table->timestamp('terms_policy_accepted_at')->nullable()->after('accepted_terms_policy_version');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['accepted_terms_policy_version', 'terms_policy_accepted_at']);
        });
    }
};
