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

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 via-red-600 to-pink-600 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Webhook Events</h1>
                        <p class="text-orange-100">Monitor and manage payment webhook events from Moyasar</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                @if(session()->has('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="text-green-700">{{ session('success') }}</p>
                    </div>
                @endif

                @if(session()->has('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                @endif

                <form method="GET" class="mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            <option value="">All Statuses</option>
                            <option value="processed" {{ request('status') === 'processed' ? 'selected' : '' }}>Processed</option>
                            <option value="unprocessed" {{ request('status') === 'unprocessed' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Type</label>
                        <select name="event_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            <option value="">All Types</option>
                            <option value="payment.paid" {{ request('event_type') === 'payment.paid' ? 'selected' : '' }}>Payment Paid</option>
                            <option value="payment.failed" {{ request('event_type') === 'payment.failed' ? 'selected' : '' }}>Payment Failed</option>
                            <option value="payment.refunded" {{ request('event_type') === 'payment.refunded' ? 'selected' : '' }}>Payment Refunded</option>
                            <option value="refund.completed" {{ request('event_type') === 'refund.completed' ? 'selected' : '' }}>Refund Completed</option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 bg-orange-600 text-white font-semibold rounded-lg hover:bg-orange-700 transition-colors">
                            Filter
                        </button>
                        <a href="{{ route('admin.payment-status.webhook-events') }}" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-400 text-center transition-colors">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                        <tr class="bg-gray-100 border-b border-gray-200">
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Event Type</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Payment ID</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Retries</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Created At</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($events as $event)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3 text-sm font-semibold text-gray-900">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $event->event_type === 'payment.paid' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $event->event_type === 'payment.failed' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $event->event_type === 'payment.refunded' ? 'bg-purple-100 text-purple-800' : '' }}
                                        {{ $event->event_type === 'refund.completed' ? 'bg-blue-100 text-blue-800' : '' }}">
                                        {{ $event->event_type }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-sm font-mono text-gray-600 break-all">{{ $event->payment_id }}</td>
                                <td class="px-6 py-3 text-sm">
                                    @if($event->processed)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 ltr:mr-1 rtl:ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                            Processed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                            <svg class="w-3 h-3 ltr:mr-1 rtl:ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $event->retry_count }}
                                    @if($event->error_message)
                                        <div class="text-xs text-red-600 mt-1">{{ Str::limit($event->error_message, 50) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $event->created_at->format('Y-m-d H:i:s') }}
                                </td>
                                <td class="px-6 py-3 text-sm">
                                    <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                        @if($event->canRetry())
                                            <form action="{{ route('admin.payment-status.webhook-retry', $event) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-amber-600 hover:text-amber-800 font-semibold" title="Retry webhook processing">
                                                    Retry
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-sm">No retry available</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                        </svg>
                                        <p class="text-lg font-medium">No webhook events found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-8">
                    {{ $events->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
