@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="mb-8">
                <a href="{{ route('welcome') }}" class="text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">
                    ← {{ __('common.back') }}
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-emerald-500 to-green-600 px-8 py-12">
                    <h1 class="text-4xl font-bold text-white mb-2">{{ __('admin.terms_and_policy') }}</h1>
                    <p class="text-emerald-100">{{ __('admin.version') }} {{ $termsPolicy->version }} • {{ __('admin.effective_date') }}: {{ $termsPolicy->effective_date?->format('Y-m-d') }}</p>
                </div>

                <div class="px-8 py-12">
                    <div class="prose prose-lg max-w-none text-gray-700 space-y-6 leading-relaxed">
                        {!! nl2br(e($termsPolicy->content)) !!}
                    </div>

                    <div class="mt-12 p-6 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-600">
                            {{ __('admin.last_updated') }}: {{ $termsPolicy->updated_at->format('Y-m-d H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('register') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors shadow-lg hover:shadow-xl transform hover:scale-105">
                    {{ __('auth.create_account') }}
                </a>
            </div>
        </div>
    </div>
@endsection
