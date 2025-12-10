@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-6 py-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.version') }} {{ $termsPolicy->version }}</h1>
                <p class="text-gray-600 mt-2">{{ __('admin.view_terms_details') }}</p>
            </div>
            <a href="{{ route('admin.terms-policies.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-colors">
                ← {{ __('admin.back') }}
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
                <p class="text-gray-600 text-sm">{{ __('admin.version') }}</p>
                <p class="text-2xl font-bold text-gray-900">{{ $termsPolicy->version }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
                <p class="text-gray-600 text-sm">{{ __('admin.effective_date') }}</p>
                <p class="text-2xl font-bold text-gray-900">{{ $termsPolicy->effective_date?->format('Y-m-d') ?? '-' }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
                <p class="text-gray-600 text-sm">{{ __('admin.status') }}</p>
                @if($termsPolicy->is_active)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-800 mt-2">
                    {{ __('admin.active') }}
                </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gray-100 text-gray-800 mt-2">
                    {{ __('admin.inactive') }}
                </span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">{{ __('admin.content') }}</h2>
            <div class="prose prose-sm max-w-none text-gray-700 space-y-4 leading-relaxed">
                {!! nl2br(e($termsPolicy->content)) !!}
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('admin.terms-policies.edit', $termsPolicy) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors shadow-lg hover:shadow-xl transform hover:scale-105">
                {{ __('admin.edit') }}
            </a>
            @if(!$termsPolicy->is_active)
                <form method="POST" action="{{ route('admin.terms-policies.destroy', $termsPolicy) }}" class="inline" onsubmit="return confirm('{{ __('admin.confirm_delete') }}');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors shadow-lg hover:shadow-xl transform hover:scale-105">
                        {{ __('admin.delete') }}
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
