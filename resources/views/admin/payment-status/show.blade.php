@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="mb-6">
            <a href="{{ route('admin.payment-status.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Payment Status
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 via-cyan-600 to-teal-600 px-8 py-6">
                        <h1 class="text-2xl font-bold text-white">Payment Details</h1>
                        <p class="text-blue-100 mt-1">Order ID: {{ $transaction->order_id }}</p>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-2 gap-6 mb-8">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Transaction ID</label>
                                <p class="text-gray-900 font-mono bg-gray-100 p-3 rounded break-all">{{ $transaction->transaction_id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Order ID</label>
                                <p class="text-gray-900 font-mono bg-gray-100 p-3 rounded">{{ $transaction->order_id }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-6 mb-8 border-t pt-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Customer</label>
                                <div class="text-gray-900">
                                    <p class="font-semibold">{{ $transaction->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $transaction->user->email }}</p>
                                    <p class="text-sm text-gray-600">{{ $transaction->user->phone }}</p>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Plan</label>
                                <p class="text-gray-900">{{ $transaction->plan->name }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-6 mb-8 border-t pt-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Amount</label>
                                <p class="text-2xl font-bold text-gray-900">{{ $transaction->total_amount }} {{ $transaction->currency }}</p>
                                <p class="text-xs text-gray-600 mt-1">
                                    Base: {{ $transaction->amount }} {{ $transaction->currency }} + Fee: {{ $transaction->fee_amount }} {{ $transaction->currency }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Billing Cycle</label>
                                <p class="text-gray-900 capitalize">{{ str_replace('_', ' ', $transaction->billing_cycle) }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-6 mb-8 border-t pt-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $transaction->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $transaction->status === 'refunded' ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ $transaction->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Payment Status</label>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                {{ $transaction->payment_status === 'captured' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $transaction->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $transaction->payment_status === 'failed' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $transaction->payment_status === 'refunded' ? 'bg-purple-100 text-purple-800' : '' }}">
                                {{ ucfirst($transaction->payment_status) }}
                            </span>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Verified</label>
                                @if($transaction->is_payment_verified)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 ltr:mr-1 rtl:ml-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Yes
                                </span>
                                @else
                                    <span class="text-gray-500">No</span>
                                @endif
                            </div>
                        </div>

                        @if($transaction->status !== 'completed' && $transaction->status !== 'failed')
                            <div class="border-t pt-6">
                                <form action="{{ route('admin.payment-status.refresh', $transaction) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                                        Refresh Payment Status
                                    </button>
                                </form>
                            </div>
                        @endif

                        @if($transaction->payment_details)
                            <div class="border-t pt-6 mt-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-4">Gateway Response</h2>
                                <pre class="bg-gray-100 p-4 rounded overflow-auto text-xs"><code>{{ json_encode($transaction->payment_details, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Timeline</h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Created At</label>
                                <p class="text-gray-900">{{ $transaction->created_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Last Status Check</label>
                                <p class="text-gray-900">
                                    @if($transaction->last_status_check_at)
                                        {{ $transaction->last_status_check_at->format('Y-m-d H:i:s') }}
                                    @else
                                        <span class="text-gray-400">Never checked</span>
                                    @endif
                                </p>
                            </div>
                            @if($transaction->refunded_at)
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Refunded At</label>
                                    <p class="text-gray-900">{{ $transaction->refunded_at->format('Y-m-d H:i:s') }}</p>
                                    @if($transaction->refund_amount)
                                        <p class="text-sm text-gray-600 mt-1">Refund: {{ $transaction->refund_amount }} {{ $transaction->currency }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if($webhookEvents->count() > 0)
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="bg-gradient-to-r from-orange-600 to-red-600 px-8 py-6">
                            <h2 class="text-xl font-bold text-white">Webhook Events</h2>
                        </div>

                        <div class="p-6">
                            <div class="space-y-3">
                                @foreach($webhookEvents as $event)
                                    <div class="border-l-4 {{ $event->processed ? 'border-green-500' : 'border-yellow-500' }} pl-4 py-2">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-semibold text-gray-900">{{ $event->event_type }}</span>
                                            @if($event->processed)
                                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Processed</span>
                                            @else
                                                <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Pending</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-600">{{ $event->created_at->format('Y-m-d H:i:s') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($transaction->statusHistory->count() > 0)
            <div class="mt-8 bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white">Status History</h2>
                </div>

                <div class="p-8">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                            <tr class="bg-gray-100 border-b border-gray-200">
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Timestamp</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Previous Status</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">New Status</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Reason</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach($transaction->statusHistory as $history)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $history->created_at->format('Y-m-d H:i:s') }}</td>
                                    <td class="px-6 py-3 text-sm">
                                        <span class="px-2 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-800">
                                            {{ $history->previous_status ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-sm">
                                        <span class="px-2 py-1 rounded text-xs font-semibold bg-blue-100 text-blue-800">
                                            {{ $history->new_status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $history->reason ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
