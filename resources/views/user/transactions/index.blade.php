@extends('layouts.app')

@section('title', __('user_transactions.my_transactions'))

@section('content')
    <div class="container py-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h2 text-primary">{{ __('user_transactions.my_transactions') }}</h1>
                <p class="text-muted">{{ __('user_transactions.view_payment_history') }}</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="text-primary mb-2">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                        <h5 class="card-title">{{ number_format($statistics['total_spent'], 2) }} {{ __('user_transactions.sar') }}</h5>
                        <p class="card-text text-muted small">{{ __('user_transactions.total_spent') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="text-info mb-2">
                            <i class="fas fa-receipt fa-2x"></i>
                        </div>
                        <h5 class="card-title">{{ $statistics['total_transactions'] }}</h5>
                        <p class="card-text text-muted small">{{ __('user_transactions.total_transactions') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="text-success mb-2">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                        <h5 class="card-title">{{ $statistics['successful_transactions'] }}</h5>
                        <p class="card-text text-muted small">{{ __('user_transactions.successful') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="text-warning mb-2">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                        <h5 class="card-title">{{ $statistics['pending_transactions'] }}</h5>
                        <p class="card-text text-muted small">{{ __('user_transactions.pending') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">{{ __('user_transactions.search') }}</label>
                        <input type="text" name="search" id="search" class="form-control"
                               value="{{ request('search') }}" placeholder="{{ __('user_transactions.transaction_id_order') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">{{ __('user_transactions.status') }}</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">{{ __('user_transactions.all_status') }}</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('user_transactions.pending') }}</option>
                            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>{{ __('user_transactions.processing') }}</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('user_transactions.completed') }}</option>
                            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>{{ __('user_transactions.failed') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="date_from" class="form-label">{{ __('user_transactions.date_from') }}</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">{{ __('user_transactions.filter') }}</button>
                        <a href="{{ route('user.transactions.index') }}" class="btn btn-outline-secondary">{{ __('user_transactions.clear') }}</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ __('user_transactions.transaction_history') }}</h5>
            </div>
            <div class="card-body p-0">
                @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>{{ __('user_transactions.transaction') }}</th>
                                <th>{{ __('user_transactions.plan') }}</th>
                                <th>{{ __('user_transactions.amount') }}</th>
                                <th>{{ __('user_transactions.status') }}</th>
                                <th>{{ __('user_transactions.date') }}</th>
                                <th>{{ __('user_transactions.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $transaction->order_id }}</strong><br>
                                            <small class="text-muted">{{ $transaction->transaction_id ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $transaction->plan->name ?? 'N/A' }}</strong><br>
                                            <small class="text-muted">{{ ucfirst($transaction->billing_cycle) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ number_format($transaction->total_amount, 2) }} {{ $transaction->currency }}</strong>
                                            @if($transaction->fee_amount > 0)
                                                <br><small class="text-muted">{{ __('user_transactions.fee') }}: {{ number_format($transaction->fee_amount, 2) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                <span class="badge
                                    {{ $transaction->status === 'completed' ? 'bg-success' :
                                       ($transaction->status === 'pending' ? 'bg-warning' :
                                       ($transaction->status === 'processing' ? 'bg-info' :
                                       ($transaction->status === 'failed' ? 'bg-danger' : 'bg-secondary'))) }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $transaction->created_at->format('M d, Y') }}<br>
                                            <small class="text-muted">{{ $transaction->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('user.transactions.show', $transaction) }}"
                                               class="btn btn-outline-primary">{{ __('user_transactions.view') }}</a>
                                            @if($transaction->isCompleted())
                                                <a href="{{ route('user.transactions.download-invoice', $transaction) }}"
                                                   class="btn btn-outline-success">{{ __('user_transactions.invoice') }}</a>
                                            @endif
                                            @if($transaction->isFailed() || ($transaction->isPending() && $transaction->expires_at && $transaction->expires_at->isFuture()))
                                                <a href="{{ route('user.transactions.retry', $transaction) }}"
                                                   class="btn btn-outline-warning">{{ __('user_transactions.retry') }}</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">{{ __('user_transactions.no_transactions_found') }}</h5>
                        <p class="text-muted">{{ __('user_transactions.no_transactions_yet') }}</p>
                        <a href="{{ route('subscriptions.index') }}" class="btn btn-primary">
                            {{ __('user_transactions.browse_plans') }}
                        </a>
                    </div>
                @endif
            </div>

            @if($transactions->hasPages())
                <div class="card-footer">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
