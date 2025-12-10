<?php

namespace App\Observers;

use App\Models\UserSubscription;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserSubscriptionObserver
{
    public function retrieved(UserSubscription $subscription)
    {
        $this->checkAndUpdateExpiredStatus($subscription);
    }

    public function created(UserSubscription $subscription)
    {
        $this->checkAndUpdateExpiredStatus($subscription);
    }

    public function updated(UserSubscription $subscription)
    {
        $this->checkAndUpdateExpiredStatus($subscription);
    }

    private function checkAndUpdateExpiredStatus(UserSubscription $subscription)
    {
        if ($subscription->status !== 'active') {
            return;
        }

        if (!$subscription->end_date) {
            return;
        }

        if (now()->isAfter($subscription->end_date)) {
            $this->expireSubscription($subscription);
        }
    }

    private function expireSubscription(UserSubscription $subscription)
    {
        try {
            $subscription->forceFill(['status' => 'expired'])->saveQuietly();

            $freePlan = Plan::where('is_free', true)->first();

            if ($freePlan) {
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
            }

            Log::info('Subscription auto-expired and user downgraded to free plan', [
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id,
                'plan_id' => $subscription->plan_id,
                'end_date' => $subscription->end_date,
                'current_date' => now()->format('Y-m-d H:i:s'),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to auto-expire subscription', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
