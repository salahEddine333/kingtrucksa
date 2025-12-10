<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    protected $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    public function index(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id())
            ->with(['plan', 'paymentMethod', 'items'])
            ->latest('created_at');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by transaction ID or order ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('order_id', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(10)->withQueryString();

        // Get user statistics
        $statistics = [
            'total_spent' => Transaction::where('user_id', Auth::id())
                ->where('status', Transaction::STATUS_COMPLETED)
                ->sum('total_amount'),
            'total_transactions' => Transaction::where('user_id', Auth::id())->count(),
            'successful_transactions' => Transaction::where('user_id', Auth::id())
                ->where('status', Transaction::STATUS_COMPLETED)
                ->count(),
            'pending_transactions' => Transaction::where('user_id', Auth::id())
                ->whereIn('status', [Transaction::STATUS_PENDING, Transaction::STATUS_PROCESSING])
                ->count(),
        ];

        return view('user.transactions.index', compact('transactions', 'statistics'));
    }

    public function show(Transaction $transaction)
    {
        // Ensure user can only view their own transactions
        if ($transaction->user_id !== Auth::id()) {
            abort(403, __('messages.unauthorized_access_transaction'));
        }

        $transaction->load(['plan', 'paymentMethod', 'items']);
        return view('user.transactions.show', compact('transaction'));
    }

    public function downloadInvoice(Transaction $transaction)
    {
        // Ensure user can only download their own invoices
        if ($transaction->user_id !== Auth::id()) {
            abort(403, __('messages.unauthorized_access_invoice'));
        }

        if (!$transaction->isCompleted()) {
            return back()->with('error', __('messages.invoice_only_available_completed'));
        }

        try {
            return $this->invoiceService->generateInvoice($transaction);
        } catch (\Exception $e) {
            return back()->with('error', __('messages.failed_to_generate_invoice', ['error' => $e->getMessage()]));
        }
    }

    public function retry(Transaction $transaction)
    {
        // Ensure user can only retry their own transactions
        if ($transaction->user_id !== Auth::id()) {
            abort(403, __('messages.unauthorized_access_transaction'));
        }

        if (!$transaction->isFailed() && !$transaction->isPending()) {
            return back()->with('error', __('messages.only_failed_pending_retryable'));
        }

        // Check if transaction hasn't expired
        if ($transaction->expires_at && $transaction->expires_at->isPast()) {
            return back()->with('error', __('messages.transaction_expired_create_new'));
        }

        // Redirect to payment gateway
        try {
            $paymentGatewayService = app(\App\Services\PaymentGatewayService::class);
            $paymentUrl = $paymentGatewayService->createPayment($transaction);
            return redirect($paymentUrl);
        } catch (\Exception $e) {
            return back()->with('error', __('messages.failed_to_retry_payment', ['error' => $e->getMessage()]));
        }
    }
}
