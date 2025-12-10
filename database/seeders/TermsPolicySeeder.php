<?php

namespace Database\Seeders;

use App\Models\TermsPolicy;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TermsPolicySeeder extends Seeder
{
    public function run(): void
    {
        $filePath = base_path('terms_&_policy.txt');

        if (!file_exists($filePath)) {
            $this->command->error("Terms and Policy file not found at: {$filePath}");
            return;
        }

        $content = file_get_contents($filePath);

        TermsPolicy::updateOrCreate(
            ['version' => 1],
            [
                'content' => $content,
                'is_active' => true,
                'effective_date' => now()->toDateString(),
            ]
        );

        $this->command->info('Terms and Policy v1 seeded successfully!');
    }
}
