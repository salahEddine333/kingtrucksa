@extends('layouts.app')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-marker {
        position: absolute;
        left: -22px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #dee2e6;
    }

    .timeline-content h6 {
        font-size: 14px;
        margin-bottom: 4px;
    }
</style>
@section('title', __('user_transactions.transaction_details'))

@section('content')
    <div class="container py-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <a href="{{ route('user.transactions.index') }}" class="btn btn-outline-secondary me-3">
                    <i class="fas fa-arrow-left"></i> {{ __('user_transactions.back') }}
                </a>
                <div>
                    <h1 class="h2 text-primary mb-0">{{ __('user_transactions.transaction_details') }}</h1>
                    <p class="text-muted">{{ $transaction->order_id }}</p>
                </div>
            </div>
            @if($transaction->isCompleted())
                <a href="{{ route('user.transactions.download-invoice', $transaction) }}"
                   class="btn btn-success">
                    <i class="fas fa-download me-2"></i>{{ __('user_transactions.download_invoice') }}
                </a>
            @endif
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Transaction Overview -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('user_transactions.transaction_overview') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.order_id') }}</label>
                                <p class="fw-bold">{{ $transaction->order_id }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.transaction_id') }}</label>
                                <p class="fw-bold">{{ $transaction->transaction_id ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.amount') }}</label>
                                <p class="fw-bold">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.fee_amount') }}</label>
                                <p class="fw-bold">{{ number_format($transaction->fee_amount, 2) }} {{ $transaction->currency }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.total_amount') }}</label>
                                <p class="fw-bold text-primary fs-5">{{ number_format($transaction->total_amount, 2) }} {{ $transaction->currency }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('waybills.payment_method') }}</label>
                                <p class="fw-bold">{{ $transaction->paymentMethod->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Plan Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('user_transactions.plan_information') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.plan_name') }}</label>
                                <p class="fw-bold">{{ $transaction->plan->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.billing_cycle') }}</label>
                                <p class="fw-bold">{{ ucfirst($transaction->billing_cycle) }}</p>
                            </div>
                        </div>

                        @if($transaction->plan && $transaction->plan->description)
                            <div class="mb-3">
                                <label class="form-label text-muted">{{ __('user_transactions.plan_description') }}</label>
                                <p>{{ $transaction->plan->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Transaction Items -->
                @if($transaction->items->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">{{ __('user_transactions.transaction_items') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                    <tr>
                                        <th>{{ __('user_transactions.item') }}</th>
                                        <th>{{ __('user_transactions.description') }}</th>
                                        <th>{{ __('user_transactions.quantity') }}</th>
                                        <th>{{ __('user_transactions.unit_price') }}</th>
                                        <th>{{ __('user_transactions.total') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($transaction->items as $item)
                                        <tr>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->unit_price, 2) }} {{ $transaction->currency }}</td>
                                            <td>{{ number_format($item->total, 2) }} {{ $transaction->currency }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Status Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('user_transactions.transaction_status') }}</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                        <span class="badge fs-6
                            {{ $transaction->status === 'completed' ? 'bg-success' :
                               ($transaction->status === 'pending' ? 'bg-warning' :
                               ($transaction->status === 'processing' ? 'bg-info' :
                               ($transaction->status === 'failed' ? 'bg-danger' : 'bg-secondary'))) }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                        </div>

                        @if($transaction->status === 'completed')
                            <p class="text-success mb-0">{{ __('user_transactions.payment_completed_successfully') }}</p>
                        @elseif($transaction->status === 'pending')
                            <p class="text-warning mb-0">{{ __('user_transactions.payment_being_processed') }}</p>
                        @elseif($transaction->status === 'processing')
                            <p class="text-info mb-0">{{ __('user_transactions.payment_under_review') }}</p>
                        @elseif($transaction->status === 'failed')
                            <p class="text-danger mb-0">{{ __('user_transactions.payment_failed') }}</p>
                        @endif

                        @if($transaction->isFailed() || ($transaction->isPending() && $transaction->expires_at && $transaction->expires_at->isFuture()))
                            <div class="mt-3">
                                <a href="{{ route('user.transactions.retry', $transaction) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-redo me-1"></i>{{ __('user_transactions.retry_payment') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('user_transactions.transaction_timeline') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">{{ __('user_transactions.transaction_created') }}</h6>
                                    <p class="text-muted small mb-0">{{ $transaction->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>

                            @if($transaction->paid_at)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-success"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">{{ __('user_transactions.payment_completed') }}</h6>
                                        <p class="text-muted small mb-0">{{ $transaction->paid_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($transaction->expires_at)
                                <div class="timeline-item">
                                    <div class="timeline-marker {{ $transaction->expires_at->isPast() ? 'bg-danger' : 'bg-warning' }}"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">{{ $transaction->expires_at->isPast() ? __('user_transactions.expired') : __('user_transactions.expires') }}</h6>
                                        <p class="text-muted small mb-0">{{ $transaction->expires_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
