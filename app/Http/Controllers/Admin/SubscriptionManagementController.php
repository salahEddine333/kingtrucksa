<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\User;
use App\Models\Transaction;
use App\Models\UserSubscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SubscriptionManagementController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'monthly_revenue' => Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'pending_payments' => Transaction::where('status', Transaction::STATUS_PROCESSING)->count(),
        ];

        $revenueChart = $this->getRevenueChartData();
        $planStats = $this->getPlanStatistics();
        $recentTransactions = Transaction::with(['user', 'plan'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.subscriptions.dashboard', compact(
            'stats',
            'revenueChart',
            'planStats',
            'recentTransactions'
        ));
    }

    public function subscriptions(Request $request)
    {
        $query = UserSubscription::with(['user', 'plan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $subscriptions = $query->orderBy('created_at', 'desc')->paginate(15);
        $plans = Plan::where('is_active', true)->get();

        return view('admin.subscriptions.index', compact('subscriptions', 'plans'));
    }

    public function transactions(Request $request)
    {
        $query = Transaction::with(['user', 'plan', 'paymentMethod']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method_id')) {
            $query->where('payment_method_id', $request->payment_method_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.subscriptions.transactions', compact('transactions'));
    }

    public function approveDirectPayment(Transaction $transaction)
    {
        if ($transaction->payment_method->code !== 'direct_payment' ||
            $transaction->status !== Transaction::STATUS_PROCESSING) {
            return back()->with('error', 'Invalid transaction for approval');
        }

        DB::beginTransaction();
        try {
            $transaction->markAsCompleted();
            $this->subscriptionService->activateSubscription($transaction);

            DB::commit();
            return back()->with('success', __('messages.direct_payment_approved'));
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', __('messages.failed_to_approve_payment', ['error' => $e->getMessage()]));
        }
    }

    public function rejectDirectPayment(Transaction $transaction, Request $request)
    {
        $this->validate($request, [
            'rejection_reason' => 'required|string|max:500'
        ]);

        $transaction->update([
            'status' => Transaction::STATUS_FAILED,
            'payment_details' => array_merge($transaction->payment_details ?? [], [
                'rejection_reason' => $request->rejection_reason,
                'rejected_at' => now(),
                'rejected_by' => auth()->guard('admin')->id(),
            ]),
        ]);

        return back()->with('success', __('messages.direct_payment_rejected'));
    }

    protected function getRevenueChartData()
    {
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');

            $months->push([
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ]);
        }

        return $months;
    }

    protected function getPlanStatistics()
    {
        return Plan::withCount(['subscriptions as active_subscriptions' => function($query) {
            $query->where('status', 'active');
        }])->get();
    }
}
