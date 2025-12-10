@extends('layouts.admin')

@section('title', __('transactions.transaction_details'))

@section('content')
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <a href="{{ route('admin.transactions.index') }}"
                           class="mr-4 text-gray-400 hover:text-gray-600 transition-colors duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ __('transactions.transaction_details') }}</h1>
                            <p class="mt-2 text-sm text-gray-600">{{ $transaction->order_id }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 rtl:space-x-reverse">
                        @if($transaction->isCompleted())
                            <a href="{{ route('admin.transactions.download-invoice', $transaction) }}"
                               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                {{ __('transactions.download_invoice') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Transaction Overview -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('transactions.transaction_overview') }}</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.order_id') }}</label>
                                    <p class="text-sm text-gray-900 font-mono bg-gray-50 px-3 py-2 rounded">{{ $transaction->order_id }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.transaction_id') }}</label>
                                    <p class="text-sm text-gray-900 font-mono bg-gray-50 px-3 py-2 rounded">{{ $transaction->transaction_id ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.amount') }}</label>
                                    <p class="text-sm text-gray-900">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.fee_amount') }}</label>
                                    <p class="text-sm text-gray-900">{{ number_format($transaction->fee_amount, 2) }} {{ $transaction->currency }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.tax_amount') }}</label>
                                    <p class="text-sm text-gray-900">{{ number_format($transaction->tax_amount, 2) }} {{ $transaction->currency }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.total_amount') }}</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ number_format($transaction->total_amount, 2) }} {{ $transaction->currency }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Information -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('transactions.user_information') }}</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.name') }}</label>
                                    <p class="text-sm text-gray-900">{{ $transaction->user->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.phone') }}</label>
                                    <p class="text-sm text-gray-900">{{ $transaction->user->phone ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.user_type') }}</label>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ ucfirst($transaction->user->user_type ?? 'N/A') }}
                                </span>
                                </div>
                                @if($transaction->user->user_type === 'company' && $transaction->user->company_name)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.company_name') }}</label>
                                        <p class="text-sm text-gray-900">{{ $transaction->user->company_name }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Plan Information -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('transactions.plan_information') }}</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.plan_name') }}</label>
                                    <p class="text-sm text-gray-900">{{ $transaction->plan->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('transactions.billing_cycle') }}</label>
                                    <p class="text-sm text-gray-900">{{ ucfirst($transaction->billing_cycle) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    @if($transaction->payment_details)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">{{ __('transactions.payment_details') }}</h3>
                            </div>
                            <div class="p-6">
                                <pre class="text-sm text-gray-600 bg-gray-50 p-4 rounded-lg overflow-x-auto">{{ json_encode($transaction->payment_details, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Status Management -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('transactions.status_management') }}</h3>
                        </div>
                        <div class="p-6">
                            <form action="{{ route('admin.transactions.update', $transaction) }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">{{ __('transactions.transaction_status') }}</label>
                                    <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                                        <option value="pending" {{ $transaction->status === 'pending' ? 'selected' : '' }}>{{ __('transactions.pending') }}</option>
                                        <option value="processing" {{ $transaction->status === 'processing' ? 'selected' : '' }}>{{ __('transactions.processing') }}</option>
                                        <option value="completed" {{ $transaction->status === 'completed' ? 'selected' : '' }}>{{ __('transactions.completed') }}</option>
                                        <option value="failed" {{ $transaction->status === 'failed' ? 'selected' : '' }}>{{ __('transactions.failed') }}</option>
                                        <option value="refunded" {{ $transaction->status === 'refunded' ? 'selected' : '' }}>{{ __('transactions.refunded') }}</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-2">{{ __('transactions.payment_status') }}</label>
                                    <select name="payment_status" id="payment_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                                        <option value="pending" {{ $transaction->payment_status === 'pending' ? 'selected' : '' }}>{{ __('transactions.pending') }}</option>
                                        <option value="authorized" {{ $transaction->payment_status === 'authorized' ? 'selected' : '' }}>{{ __('transactions.authorized') }}</option>
                                        <option value="captured" {{ $transaction->payment_status === 'captured' ? 'selected' : '' }}>{{ __('transactions.captured') }}</option>
                                        <option value="failed" {{ $transaction->payment_status === 'failed' ? 'selected' : '' }}>{{ __('transactions.failed') }}</option>
                                        <option value="refunded" {{ $transaction->payment_status === 'refunded' ? 'selected' : '' }}>{{ __('transactions.refunded') }}</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('transactions.admin_notes') }}</label>
                                    <textarea name="admin_notes" id="admin_notes" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent"
                                              placeholder="{{ __('transactions.add_notes_about_transaction') }}">{{ $transaction->meta_data['admin_notes'] ?? '' }}</textarea>
                                </div>

                                <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                                    {{ __('transactions.update_transaction') }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Quick Info -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('transactions.quick_info') }}</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">{{ __('transactions.status') }}</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-800' :
                                   ($transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                   ($transaction->status === 'processing' ? 'bg-blue-100 text-blue-800' :
                                   ($transaction->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">{{ __('transactions.payment_method') }}</span>
                                <span class="text-sm font-medium text-gray-900">{{ $transaction->paymentMethod->name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">{{ __('transactions.created') }}</span>
                                <span class="text-sm font-medium text-gray-900">{{ $transaction->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            @if($transaction->paid_at)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">{{ __('transactions.paid_at') }}</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $transaction->paid_at->format('M d, Y H:i') }}</span>
                                </div>
                            @endif
                            @if($transaction->expires_at)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">{{ __('transactions.expires_at') }}</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $transaction->expires_at->format('M d, Y H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
