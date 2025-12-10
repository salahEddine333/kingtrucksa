<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\UserSubscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function activateSubscription(Transaction $transaction): UserSubscription
    {
        DB::beginTransaction();
        try {
            // Deactivate all existing active subscriptions
            UserSubscription::where('user_id', $transaction->user_id)
                ->where('status', 'active')
                ->update([
                    'status' => 'cancelled',
                    'end_date' => now(),
                ]);

            // Calculate subscription dates
            $startDate = now();
            $endDate = $this->calculateEndDate($startDate, $transaction->billing_cycle, $transaction->plan->validity_days);

            // Create new subscription
            $subscription = UserSubscription::create([
                'user_id' => $transaction->user_id,
                'plan_id' => $transaction->plan_id,
                'status' => 'active',
                'start_date' => $startDate,
                'end_date' => $endDate,
                'billing_cycle' => $transaction->billing_cycle,
                'amount_paid' => $transaction->amount,
                'payment_method' => $transaction->paymentMethod->name,
                'transaction_id' => $transaction->transaction_id,
                'documents_used' => 0,
                'documents_remaining' => $transaction->plan->n_docs ?? 0,
                'features_data' => $transaction->plan->features,
                'meta_data' => [
                    'activated_at' => now(),
                    'transaction_reference' => $transaction->id,
                ],
            ]);

            // Update user's plan
            User::where('id', $transaction->user_id)
                ->update(['plan_id' => $transaction->plan_id]);

            DB::commit();
            return $subscription;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function upgradeSubscription(User $user, Transaction $transaction): UserSubscription
    {
        DB::beginTransaction();
        try {
            $currentSubscription = UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->first();

            if ($currentSubscription) {
                // Calculate prorated refund/credit
                $proratedAmount = $this->calculateProratedAmount($currentSubscription);

                // Deactivate current subscription
                $currentSubscription->update(['status' => 'upgraded']);
            }

            // Activate new subscription
            $newSubscription = $this->activateSubscription($transaction);

            DB::commit();
            return $newSubscription;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function cancelSubscription(UserSubscription $subscription, string $reason = null): bool
    {
        $subscription->update([
            'status' => 'cancelled',
            'end_date' => now(),
            'meta_data' => array_merge($subscription->meta_data ?? [], [
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]),
        ]);

        return true;
    }

    public function renewSubscription(UserSubscription $subscription): bool
    {
        if ($subscription->billing_cycle === 'lifetime') {
            return false; // Lifetime subscriptions don't renew
        }

        $newEndDate = $this->calculateEndDate($subscription->end_date, $subscription->billing_cycle, $subscription->plan->validity_days);

        $subscription->update([
            'end_date' => $newEndDate,
            'meta_data' => array_merge($subscription->meta_data ?? [], [
                'last_renewed_at' => now(),
            ]),
        ]);

        return true;
    }

    public function checkExpiredSubscriptions(): int
    {
        $expiredCount = 0;
        $expiredSubscriptions = UserSubscription::where('status', 'active')
            ->where('end_date', '<', now())
            ->get();

        foreach ($expiredSubscriptions as $subscription) {
            $subscription->update(['status' => 'expired']);

            // Reset user to free plan
            $freePlan = \App\Models\Plan::where('is_free', true)->first();
            if ($freePlan) {
                User::where('id', $subscription->user_id)
                    ->update(['plan_id' => $freePlan->id]);
            }

            $expiredCount++;
        }

        return $expiredCount;
    }

    protected function calculateEndDate(Carbon $startDate, string $billingCycle, $nbDays = null): Carbon
    {
        if($nbDays > 0) {
            return $startDate->copy()->addDays(intval($nbDays));
        }
        switch ($billingCycle) {
            case 'monthly':
                return $startDate->copy()->addMonth();
            case 'annual':
                return $startDate->copy()->addYear();
            case 'lifetime':
                return $startDate->copy()->addYears(99); // Far future date
            default:
                throw new \InvalidArgumentException('Invalid billing cycle');
        }
    }

    protected function calculateProratedAmount(UserSubscription $subscription): float
    {
        if ($subscription->billing_cycle === 'lifetime') {
            return 0;
        }

        $totalDays = $subscription->start_date->diffInDays($subscription->end_date);
        $remainingDays = now()->diffInDays($subscription->end_date);

        if ($remainingDays <= 0) {
            return 0;
        }

        return ($subscription->amount_paid / $totalDays) * $remainingDays;
    }
}
