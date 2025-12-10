<?php

namespace App\Console\Commands;

use App\Models\UserSubscription;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckExpiredSubscriptions extends Command
{
    protected $signature = 'subscriptions:check-expired';

    protected $description = 'Check and update expired subscriptions, automatically downgrade users to free plan';

    public function handle()
    {
        try {
            $expiredCount = 0;
            $downgradedCount = 0;

            $expiredSubscriptions = UserSubscription::where('status', 'active')
                ->where('end_date', '<', now())
                ->get();

            $freePlan = Plan::where('is_free', true)->first();

            if (!$freePlan) {
                $this->error('Free plan not found in database!');
                Log::error('CheckExpiredSubscriptions: Free plan not found');
                return 1;
            }

            foreach ($expiredSubscriptions as $subscription) {
                try {
                    $subscription->update(['status' => 'expired']);
                    $expiredCount++;

                    User::where('id', $subscription->user_id)
                        ->update(['plan_id' => $freePlan->id]);

                    UserSubscription::create([
                        'user_id' => $subscription->user_id,
                        'plan_id' => $freePlan->id,
                        'status' => 'active',
                        'start_date' => now(),
                        'end_date' => null,
                        'billing_cycle' => 'lifetime',
                        'amount_paid' => 0,
                        'payment_method' => 'system',
                        'transaction_id' => null,
                        'documents_used' => 0,
                        'documents_remaining' => $freePlan->n_docs ?? 0,
                        'features_data' => $freePlan->features,
                        'meta_data' => [
                            'auto_downgraded_from' => $subscription->id,
                            'downgraded_at' => now(),
                            'previous_plan_id' => $subscription->plan_id,
                        ],
                    ]);

                    $downgradedCount++;

                    Log::info('Subscription auto-expired by command', [
                        'subscription_id' => $subscription->id,
                        'user_id' => $subscription->user_id,
                        'plan_id' => $subscription->plan_id,
                        'end_date' => $subscription->end_date,
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to process expired subscription', [
                        'subscription_id' => $subscription->id,
                        'error' => $e->getMessage(),
                    ]);
                    $this->error("Failed to process subscription {$subscription->id}: {$e->getMessage()}");
                }
            }

            $this->info("Checked subscriptions complete!");
            $this->info("Expired subscriptions updated: {$expiredCount}");
            $this->info("Users downgraded to free plan: {$downgradedCount}");

            Log::info('CheckExpiredSubscriptions command completed', [
                'expired_count' => $expiredCount,
                'downgraded_count' => $downgradedCount,
            ]);

            return 0;
        } catch (\Exception $e) {
            $this->error("Command failed: {$e->getMessage()}");
            Log::error('CheckExpiredSubscriptions command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return 1;
        }
    }
}
