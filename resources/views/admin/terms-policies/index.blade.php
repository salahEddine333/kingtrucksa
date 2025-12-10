@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-6 py-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.terms_policies') }}</h1>
                <p class="text-gray-600 mt-2">{{ __('admin.manage_terms_policies') }}</p>
            </div>
            <a href="{{ route('admin.terms-policies.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors shadow-lg hover:shadow-xl transform hover:scale-105">
                <svg class="w-5 h-5 inline ltr:mr-2 rtl:ml-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                </svg>
                {{ __('admin.new_version') }}
            </a>
        </div>

        @if($termsPolicies->count() > 0)
            <div class="bg-white rounded-lg shadow-md border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                        <tr class="border-b border-gray-200 bg-gray-50">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">{{ __('admin.version') }}</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">{{ __('admin.effective_date') }}</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">{{ __('admin.created_at') }}</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">{{ __('admin.status') }}</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">{{ __('admin.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($termsPolicies as $termsPolicy)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">{{ __('admin.version') }} {{ $termsPolicy->version }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-600">{{ $termsPolicy->effective_date?->format('Y-m-d') ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-600">{{ $termsPolicy->created_at->format('Y-m-d H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($termsPolicy->is_active)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    {{ __('admin.active') }}
                                </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                    {{ __('admin.inactive') }}
                                </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.terms-policies.show', $termsPolicy) }}" class="text-emerald-600 hover:text-emerald-900 font-semibold transition-colors" title="{{ __('admin.view') }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.terms-policies.edit', $termsPolicy) }}" class="text-blue-600 hover:text-blue-900 font-semibold transition-colors" title="{{ __('admin.edit') }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        @if(!$termsPolicy->is_active)
                                            <form method="POST" action="{{ route('admin.terms-policies.destroy', $termsPolicy) }}" class="inline" onsubmit="return confirm('{{ __('admin.confirm_delete') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold transition-colors" title="{{ __('admin.delete') }}">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-600">
                                    {{ __('admin.no_terms_policies') }}
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($termsPolicies->hasPages())
                <div class="mt-6">
                    {{ $termsPolicies->links() }}
                </div>
            @endif
        @else
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('admin.no_terms_policies') }}</h3>
                <p class="text-gray-600 mb-6">{{ __('admin.create_first_terms_policy') }}</p>
                <a href="{{ route('admin.terms-policies.create') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors shadow-lg hover:shadow-xl transform hover:scale-105">
                    {{ __('admin.create_first_version') }}
                </a>
            </div>
        @endif
    </div>
@endsection
