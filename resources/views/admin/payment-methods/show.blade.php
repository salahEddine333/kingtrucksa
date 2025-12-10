@extends('layouts.admin')

@section('title', __('Payment Method Details'))

@section('content')
    <div class="min-h-screen bg-gray-50 py-8 max-w-4xl mx-auto">
        <div class="px-4 sm:px-6 lg:px-2">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <a href="{{ route('admin.payment-methods.index') }}"
                           class="mr-4 text-gray-400 hover:text-gray-600 transition-colors duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ $paymentMethod->translation->name ?? $paymentMethod->name }}</h1>
                            <p class="mt-2 text-sm text-gray-600">{{ __('Payment method details and configuration') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 rtl:space-x-reverse">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $paymentMethod->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $paymentMethod->is_active ? __('Active') : __('Inactive') }}
                    </span>
                        <a href="{{ route('admin.payment-methods.edit', $paymentMethod) }}"
                           class="inline-flex items-center px-4 py-2 bg-saudi-600 hover:bg-saudi-700 text-white font-medium rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            {{ __('Edit') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Information -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Basic Information') }}</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('Code') }}</label>
                                    <p class="text-sm text-gray-900 font-mono bg-gray-50 px-3 py-2 rounded">{{ $paymentMethod->code }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('Name') }}</label>
                                    <p class="text-sm text-gray-900">{{ $paymentMethod->name }}</p>
                                </div>
                            </div>

                            @if($paymentMethod->description)
                                <div class="mt-6">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('Description') }}</label>
                                    <p class="text-sm text-gray-900">{{ $paymentMethod->description }}</p>
                                </div>
                            @endif

                            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('Sort Order') }}</label>
                                    <p class="text-sm text-gray-900">{{ $paymentMethod->sort_order }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('Created') }}</label>
                                    <p class="text-sm text-gray-900">{{ $paymentMethod->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fee Configuration -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Fee Configuration') }}</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <svg class="w-8 h-8 text-saudi-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div class="ltr:ml-4 rtl:mr-4">
                                            <p class="text-sm font-medium text-gray-500">{{ __('Percentage Fee') }}</p>
                                            <p class="text-2xl font-bold text-gray-900">{{ $paymentMethod->fee_percentage }}%</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <svg class="w-8 h-8 text-saudi-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                            </svg>
                                        </div>
                                        <div class="ltr:ml-4 rtl:mr-4">
                                            <p class="text-sm font-medium text-gray-500">{{ __('Fixed Fee') }}</p>
                                            <p class="text-2xl font-bold text-gray-900">{{ number_format($paymentMethod->fee_fixed, 2) }} SAR</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fee Calculator -->
                            <div class="mt-6 bg-blue-50 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-blue-900 mb-3">{{ __('Fee Calculator') }}</h4>
                                <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                    <div class="flex-1">
                                        <input type="number" id="amount-input" placeholder="{{ __('Enter amount') }}"
                                               class="w-full px-3 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    <div class="text-sm text-blue-700">
                                        <span class="font-medium">{{ __('Total Fee') }}:</span>
                                        <span id="calculated-fee" class="font-bold">0.00 SAR</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Supported Currencies -->
                    @if($paymentMethod->supported_currencies)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">{{ __('Supported Currencies') }}</h3>
                            </div>
                            <div class="p-6">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($paymentMethod->supported_currencies as $currency)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $currency }}
                            </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Translations -->
                    @if($paymentMethod->translations->count() > 0)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">{{ __('Translations') }}</h3>
                            </div>
                            <div class="p-6 space-y-6">
                                @foreach($paymentMethod->translations as $translation)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex items-center justify-between mb-3">
                                            <h4 class="text-sm font-medium text-gray-900">
                                                {{ strtoupper($translation->locale) }} - {{ $translation->locale === 'ar' ? 'العربية' : 'English' }}
                                            </h4>
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $translation->locale }}
                                </span>
                                        </div>

                                        <div class="space-y-3">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-500 mb-1">{{ __('Name') }}</label>
                                                <p class="text-sm text-gray-900">{{ $translation->name }}</p>
                                            </div>

                                            @if($translation->description)
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">{{ __('Description') }}</label>
                                                    <p class="text-sm text-gray-900">{{ $translation->description }}</p>
                                                </div>
                                            @endif

                                            @if($translation->instructions)
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">{{ __('Instructions') }}</label>
                                                    <p class="text-sm text-gray-900">{{ $translation->instructions }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Icon -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Icon') }}</h3>
                        </div>
                        <div class="p-6 text-center">
                            @if($paymentMethod->icon)
                                <img src="{{ asset('storage/' . $paymentMethod->icon) }}" alt="{{ $paymentMethod->name }}"
                                     class="w-24 h-24 mx-auto rounded-lg object-cover border border-gray-200">
                            @else
                                <div class="w-24 h-24 mx-auto bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">{{ __('No icon uploaded') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Quick Actions') }}</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <form action="{{ route('admin.payment-methods.toggle-status', $paymentMethod) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="w-full px-4 py-2 {{ $paymentMethod->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }} font-medium rounded-lg transition-colors duration-200">
                                    {{ $paymentMethod->is_active ? __('Deactivate') : __('Activate') }}
                                </button>
                            </form>

                            <a href="{{ route('admin.payment-methods.edit', $paymentMethod) }}"
                               class="w-full inline-flex items-center justify-center px-4 py-2 bg-saudi-100 text-saudi-700 hover:bg-saudi-200 font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                {{ __('Edit Method') }}
                            </a>

                            <form action="{{ route('admin.payment-methods.destroy', $paymentMethod) }}" method="POST"
                                  onsubmit="return confirm('{{ __('Are you sure you want to delete this payment method?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full px-4 py-2 bg-red-100 text-red-700 hover:bg-red-200 font-medium rounded-lg transition-colors duration-200">
                                    {{ __('Delete Method') }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Usage Statistics') }}</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">{{ __('Total Transactions') }}</span>
                                <span class="text-sm font-medium text-gray-900">{{ $paymentMethod->transactions()->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">{{ __('Successful Payments') }}</span>
                                <span class="text-sm font-medium text-green-600">{{ $paymentMethod->transactions()->where('status', 'completed')->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">{{ __('Failed Payments') }}</span>
                                <span class="text-sm font-medium text-red-600">{{ $paymentMethod->transactions()->where('status', 'failed')->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const amountInput = document.getElementById('amount-input');
        const calculatedFee = document.getElementById('calculated-fee');
        const feePercentage = {{ $paymentMethod->fee_percentage }};
        const feeFixed = {{ $paymentMethod->fee_fixed }};

        amountInput.addEventListener('input', function() {
            const amount = parseFloat(this.value) || 0;
            const fee = (amount * feePercentage / 100) + feeFixed;
            calculatedFee.textContent = fee.toFixed(2) + ' SAR';
        });
    });
</script>
