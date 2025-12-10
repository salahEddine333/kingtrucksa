@extends('layouts.admin')

@section('title', __('payments.payment_methods'))

@section('content')
    <div class="min-h-screen bg-gray-50 py-8 max-w-5xl mx-auto">
        <div class="px-4 sm:px-6 lg:px-2">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ __('payments.payment_methods') }}</h1>
                        <p class="mt-2 text-sm text-gray-600">{{ __('payments.manage_payment_methods') }}</p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <a href="{{ route('admin.payment-methods.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                            <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            {{ __('payments.add_payment_method') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                <div class="p-6">
                    <form method="GET" class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="{{ __('common.search') }} {{ __('payments.payment_methods') }}..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                        </div>
                        <div class="sm:w-48">
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                                <option value="">{{ __('payments.all_status') }}</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('payments.active') }}</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>{{ __('common.inactive') }}</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors duration-200">
                                {{ __('common.filter') }}
                            </button>
                            <a href="{{ route('admin.payment-methods.index') }}"
                               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                                {{ __('common.clear') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Payment Methods Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @forelse($paymentMethods as $method)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                        <div class="p-6">
                            <!-- Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center">
                                    @if($method->icon)
                                        <img src="{{ asset('storage/' . $method->icon) }}" alt="{{ $method->name }}"
                                             class="w-12 h-12 rounded-lg object-cover mr-3">
                                    @else
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center ltr:mr-3 rtl:ml-3">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $method->translation->name ?? $method->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $method->code }}</p>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $method->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $method->is_active ? __('payments.active') : __('common.inactive') }}
                        </span>
                            </div>

                            <!-- Description -->
                            @if($method->description)
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $method->translation->description ?? $method->description }}</p>
                            @endif

                            <!-- Fees -->
                            <div class="mb-4">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">{{ __('payments.percentage_fee') }}:</span>
                                    <span class="font-medium">{{ $method->fee_percentage }}%</span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">{{ __('payments.fixed_fee_sar') }}:</span>
                                    <span class="font-medium">{{ number_format($method->fee_fixed, 2) }} {{ __('payments.sar') }}</span>
                                </div>
                            </div>

                            <!-- Supported Currencies -->
                            @if($method->supported_currencies)
                                <div class="mb-4">
                                    <p class="text-xs text-gray-500 mb-2">{{ __('payments.supported_currencies') }}:</p>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($method->supported_currencies as $currency)
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $currency }}
                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                    <a href="{{ route('admin.payment-methods.show', $method) }}"
                                       class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.payment-methods.edit', $method) }}"
                                       class="text-gray-400 hover:text-saudi-600 transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                </div>

                                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                    <!-- Toggle Status -->
                                    <form action="{{ route('admin.payment-methods.toggle-status', $method) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="text-sm px-3 py-1 rounded {{ $method->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }} transition-colors duration-200">
                                            {{ $method->is_active ? __('payments.deactivate') : __('payments.activate') }}
                                        </button>
                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.payment-methods.destroy', $method) }}" method="POST"
                                          class="inline" onsubmit="return confirm('{{ __('payments.are_you_sure_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 transition-colors duration-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('payments.no_payment_methods') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('payments.get_started_by_creating') }}</p>
                            <div class="mt-6">
                                <a href="{{ route('admin.payment-methods.create') }}"
                                   class="inline-flex items-center px-4 py-2 bg-saudi-600 hover:bg-saudi-700 text-white font-medium rounded-lg transition-colors duration-200">
                                    <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    {{ __('payments.add_payment_method') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($paymentMethods->hasPages())
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-4">
                    {{ $paymentMethods->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

<script>
    // Auto-hide success/error messages
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });
    });
</script>
