<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run()
    {
        Plan::create([
            'name' => 'Free Plan',
            'slug' => 'free',
            'n_docs' => 1,
            'is_free' => true,
            'description' => 'Basic free plan with limited features',
            'features' => json_encode([
                '1 driver account',
                '1 vehicle',
                'Basic support'
            ]),
            'monthly_price' => 0,
            'annual_price' => 0,
            'lifetime_price' => 0,
            'recommended' => false,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'n_docs' => 5,
            'is_free' => false,
            'description' => 'Perfect for small businesses',
            'features' => json_encode([
                'Up to 5 drivers',
                'Up to 10 vehicles',
                'Priority support'
            ]),
            'monthly_price' => 9.99,
            'annual_price' => 99.99,
            'lifetime_price' => 199.99,
            'recommended' => false,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Business',
            'slug' => 'business',
            'n_docs' => 20,
            'is_free' => false,
            'description' => 'For growing businesses',
            'features' => json_encode([
                'Up to 20 drivers',
                'Unlimited vehicles',
                '24/7 support'
            ]),
            'monthly_price' => 29.99,
            'annual_price' => 299.99,
            'lifetime_price' => 599.99,
            'recommended' => true,
            'is_active' => true,
        ]);
    }
}
