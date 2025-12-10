<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\DB;

class DocumentUsageService
{
    public function canUserCreateDocument(User $user): bool
    {
        $activeSubscription = $user->activeSubscription();

        if (!$activeSubscription) {
            return false;
        }

        return $activeSubscription->canCreateDocument();
    }

    public function getUserDocumentUsage(User $user): array
    {
        $activeSubscription = $user->activeSubscription();

        if (!$activeSubscription) {
            return [
                'active' => false,
                'documents_used' => 0,
                'documents_total' => 0,
                'documents_remaining' => 0,
                'usage_percentage' => 0,
                'can_create' => false,
                'message' => 'No active subscription found',
            ];
        }

        return [
            'active' => true,
            'subscription_id' => $activeSubscription->id,
            'plan_name' => $activeSubscription->plan->name,
            'documents_used' => $activeSubscription->documents_used,
            'documents_total' => $activeSubscription->plan->n_docs,
            'documents_remaining' => $activeSubscription->getRemainingDocuments(),
            'usage_percentage' => $activeSubscription->getDocumentUsagePercentage(),
            'can_create' => $activeSubscription->canCreateDocument(),
            'days_remaining' => $activeSubscription->getDaysRemaining(),
            'end_date' => $activeSubscription->end_date,
            'is_expired' => $activeSubscription->isExpired(),
        ];
    }

    public function consumeDocument(User $user): bool
    {
        $activeSubscription = $user->activeSubscription();

        if (!$activeSubscription) {
            return false;
        }

        return $activeSubscription->consumeDocument();
    }

    public function canCreateDocument(User $user): bool
    {
        return $this->canUserCreateDocument($user);
    }

    public function getSubscriptionStatus(User $user): ?UserSubscription
    {
        return $user->activeSubscription();
    }

    public function getRemainingDocuments(User $user): ?int
    {
        $activeSubscription = $user->activeSubscription();

        if (!$activeSubscription) {
            return null;
        }

        return $activeSubscription->getRemainingDocuments();
    }

    public function getDocumentUsagePercentage(User $user): float
    {
        $activeSubscription = $user->activeSubscription();

        if (!$activeSubscription) {
            return 0;
        }

        return $activeSubscription->getDocumentUsagePercentage();
    }

    public function validateDocumentCreation(User $user): array
    {
        $usage = $this->getUserDocumentUsage($user);

        if (!$usage['active']) {
            return [
                'valid' => false,
                'message' => __('messages.no_active_subscription'),
                'code' => 'NO_ACTIVE_SUBSCRIPTION',
            ];
        }

        if ($usage['is_expired']) {
            return [
                'valid' => false,
                'message' => __('messages.subscription_expired'),
                'code' => 'SUBSCRIPTION_EXPIRED',
            ];
        }

        if (!$usage['can_create']) {
            return [
                'valid' => false,
                'message' => __('messages.document_limit_exceeded', [
                    'limit' => $usage['documents_total'],
                    'used' => $usage['documents_used'],
                ]),
                'code' => 'DOCUMENT_LIMIT_EXCEEDED',
            ];
        }

        if ($usage['documents_remaining'] > 0 && $usage['documents_remaining'] <= 3) {
            return [
                'valid' => true,
                'warning' => __('messages.low_document_quota', [
                    'remaining' => $usage['documents_remaining'],
                ]),
                'code' => 'LOW_DOCUMENT_QUOTA',
            ];
        }

        return [
            'valid' => true,
            'message' => __('messages.document_creation_allowed'),
            'code' => 'ALLOWED',
        ];
    }

    public function resetDocumentCounter(UserSubscription $subscription): void
    {
        $subscription->update([
            'documents_used' => 0,
            'documents_remaining' => $subscription->plan->n_docs ?? 0,
        ]);
    }

    public function initializeDocumentTracking(UserSubscription $subscription): void
    {
        $subscription->update([
            'documents_used' => 0,
            'documents_remaining' => $subscription->plan->n_docs ?? 0,
            'features_data' => $subscription->plan->features,
        ]);
    }
}
