<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\PaymentMethod;
use App\Models\UserSubscription;
use App\Services\InvoiceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    protected $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'plan', 'paymentMethod', 'items'])
            ->latest('created_at');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by payment method
        if ($request->filled('payment_method_id')) {
            $query->where('payment_method_id', $request->payment_method_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by transaction ID, order ID, or user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('order_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $transactions = $query->paginate(15)->withQueryString();

        // Get statistics
        $statistics = $this->getTransactionStatistics();

        // Get filter options
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('admin.transactions.index', compact('transactions', 'statistics', 'paymentMethods'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'plan', 'paymentMethod', 'items', 'logs']);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', [
                    Transaction::STATUS_PENDING,
                    Transaction::STATUS_PROCESSING,
                    Transaction::STATUS_COMPLETED,
                    Transaction::STATUS_FAILED,
                    Transaction::STATUS_REFUNDED,
                ]),
            'payment_status' => 'required|in:' . implode(',', [
                    Transaction::PAYMENT_STATUS_PENDING,
                    Transaction::PAYMENT_STATUS_AUTHORIZED,
                    Transaction::PAYMENT_STATUS_CAPTURED,
                    Transaction::PAYMENT_STATUS_FAILED,
                    Transaction::PAYMENT_STATUS_REFUNDED,
                ]),
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $oldStatus = $transaction->status;

            $transaction->update([
                'status' => $validated['status'],
                'payment_status' => $validated['payment_status'],
                'meta_data' => array_merge($transaction->meta_data ?? [], [
                    'admin_notes' => $validated['admin_notes'] ?? null,
                    'status_updated_by' => auth()->guard('admin')->id(),
                    'status_updated_at' => now(),
                    'previous_status' => $oldStatus,
                ]),
            ]);

            // Update subscription status if needed
            $this->updateSubscriptionStatus($transaction);

            // Log the status change
            $transaction->logs()->create([
                'provider' => 'admin',
                'event_type' => 'status_update',
                'status' => 'success',
                'request_data' => $validated,
                'response_data' => [
                    'message' => 'Status updated by admin',
                    'previous_status' => $oldStatus,
                    'new_status' => $validated['status'],
                ],
            ]);

            DB::commit();
            return redirect()
                ->route('admin.transactions.show', $transaction)
                ->with('success', __('messages.transaction_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('messages.failed_to_update_transaction', ['error' => $e->getMessage()]));
        }
    }

    public function downloadInvoice(Transaction $transaction)
    {
        if (!$transaction->isCompleted()) {
            return back()->with('error', __('messages.invoice_only_for_completed'));
        }

        try {
            return $this->invoiceService->generateInvoice($transaction);
        } catch (\Exception $e) {
            return back()->with('error', __('messages.failed_to_generate_invoice', ['error' => $e->getMessage()]));
        }
    }

    public function export(Request $request)
    {
        $query = Transaction::with(['user', 'plan', 'paymentMethod'])
            ->latest('created_at');

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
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
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('order_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $transactions = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="transactions_' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Add headers
            fputcsv($file, [
                'Transaction ID',
                'Order ID',
                'User Name',
                'User Phone',
                'User Type',
                'Plan Name',
                'Billing Cycle',
                'Amount',
                'Fee Amount',
                'Tax Amount',
                'Total Amount',
                'Currency',
                'Status',
                'Payment Status',
                'Payment Method',
                'Created At',
                'Paid At',
                'Admin Notes',
            ]);

            // Add data
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->transaction_id ?? 'N/A',
                    $transaction->order_id,
                    $transaction->user->name ?? 'N/A',
                    $transaction->user->phone ?? 'N/A',
                    $transaction->user->user_type ?? 'N/A',
                    $transaction->plan->name ?? 'N/A',
                    ucfirst($transaction->billing_cycle),
                    number_format($transaction->amount, 2),
                    number_format($transaction->fee_amount, 2),
                    number_format($transaction->tax_amount, 2),
                    number_format($transaction->total_amount, 2),
                    $transaction->currency,
                    ucfirst($transaction->status),
                    ucfirst($transaction->payment_status),
                    $transaction->paymentMethod->name ?? 'N/A',
                    $transaction->created_at->format('Y-m-d H:i:s'),
                    $transaction->paid_at ? $transaction->paid_at->format('Y-m-d H:i:s') : 'N/A',
                    $transaction->meta_data['admin_notes'] ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function updateSubscriptionStatus(Transaction $transaction): void
    {
        if ($transaction->status === Transaction::STATUS_COMPLETED) {
            // Cancel all active subscriptions for this user
            UserSubscription::where('user_id', $transaction->user_id)
                ->where('status', 'active')
                ->update([
                    'status' => 'cancelled',
                    'end_date' => now(),
                ]);

            $endDate = $this->calculateEndDate($transaction->billing_cycle, $transaction->plan->validity_days);

            // Create new active subscription
            UserSubscription::create([
                'user_id' => $transaction->user_id,
                'plan_id' => $transaction->plan_id,
                'status' => 'active',
                'start_date' => now(),
                'end_date' => $endDate,
                'billing_cycle' => $transaction->billing_cycle,
                'amount_paid' => $transaction->amount,
                'payment_method' => $transaction->paymentMethod->name,
                'transaction_id' => $transaction->transaction_id,
                'documents_used' => 0,
                'documents_remaining' => $transaction->plan->n_docs ?? 0,
                'meta_data' => [
                    'plan_features' => $transaction->plan->features,
                    'activated_by_admin' => true,
                    'activated_at' => now(),
                ],
            ]);

            // Update user's plan
            $transaction->user->update(['plan_id' => $transaction->plan_id]);
        } elseif ($transaction->status === Transaction::STATUS_FAILED) {
            $subscription = UserSubscription::where('user_id', $transaction->user_id)
                ->where('plan_id', $transaction->plan_id)
                ->first();
            if ($subscription) {
                $subscription->update(['status' => 'failed']);
            }
        } elseif ($transaction->status === Transaction::STATUS_REFUNDED) {
            $subscription = UserSubscription::where('user_id', $transaction->user_id)
                ->where('plan_id', $transaction->plan_id)
                ->first();
            if ($subscription) {
                $subscription->update(['status' => 'cancelled']);
            }
            $transaction->user->subscribeToFreePlan();
        } elseif ($transaction->status === Transaction::STATUS_PENDING) {
            $subscription = UserSubscription::where('user_id', $transaction->user_id)
                ->where('plan_id', $transaction->plan_id)
                ->first();
            if ($subscription) {
                $subscription->update(['status' => 'pending']);
            }
        }
    }

    protected function calculateEndDate(string $billingCycle, $validityDays = null): ?Carbon
    {
        if ($validityDays > 0) {
            return now()->addDays(intval($validityDays));
        }
        return match($billingCycle) {
            'monthly' => now()->addMonth(),
            'annual' => now()->addYear(),
            'lifetime' => null,
            default => now()->addMonth(),
        };
    }

    protected function getTransactionStatistics(): array
    {
        return [
            'total_amount' => Transaction::where('status', Transaction::STATUS_COMPLETED)->sum('total_amount'),
            'total_count' => Transaction::count(),
            'pending_count' => Transaction::where('status', Transaction::STATUS_PENDING)->count(),
            'processing_count' => Transaction::where('status', Transaction::STATUS_PROCESSING)->count(),
            'completed_count' => Transaction::where('status', Transaction::STATUS_COMPLETED)->count(),
            'failed_count' => Transaction::where('status', Transaction::STATUS_FAILED)->count(),
            'refunded_count' => Transaction::where('status', Transaction::STATUS_REFUNDED)->count(),
            'monthly_revenue' => Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount'),
            'today_revenue' => Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->whereDate('created_at', now()->toDateString())
                ->sum('total_amount'),
        ];
    }
}
