@extends('layouts.admin')
@section('content')
    <div class="max-w-7xl mx-auto mt-8">
        <div class="px-4 sm:px-6 lg:px-2">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-2xl font-semibold text-gray-900">{{ __('subscription_plans.index.title') }}</h1>
                    <p class="mt-2 text-sm text-gray-700">{{ __('subscription_plans.index.description') }}</p>
                </div>
                <div class="mt-4 sm:mt-0 sm:mr-16 sm:flex-none">
                    <a href="{{ route('admin.plans.create') }}"
                       class="inline-flex items-center justify-center rounded-md border border-transparent bg-blue-600 hover:bg-blue-700 transition duration-200 px-4 py-2 text-sm font-medium text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        {{ __('subscription_plans.index.add_new_plan') }}
                    </a>
                </div>
            </div>
            <div class="mt-8 flex flex-col">
                <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('subscription_plans.index.plan_name') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('subscription_plans.index.type') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('subscription_plans.index.prices') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('subscription_plans.index.users') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('subscription_plans.index.active_subscriptions') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('subscription_plans.index.status') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('common.order') }}
                                    </th>
                                    <th scope="col" class="relative px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('subscription_plans.index.actions') }}
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($plans as $plan)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900 flex items-center">
                                                        {{ $plan->translation->name ?? $plan->name }}
                                                        @if($plan->recommended)
                                                            <span class="rtl:mr-2 ltr:ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                                {{ __('subscription_plans.index.recommended_label') }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="text-sm text-gray-500">{{ $plan->slug }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($plan->is_free)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    {{ __('subscription_plans.index.free') }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ __('subscription_plans.index.paid') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <div class="space-y-1">
                                                @if($plan->monthly_price)
                                                    <div>{{ __('subscription_plans.index.monthly') }}: {{ number_format(floatval($plan->monthly_price), 2) }} {{ __('subscription_plans.index.currency') }}</div>
                                                @endif
                                                @if($plan->annual_price)
                                                    <div>{{ __('subscription_plans.index.annual') }}: {{ number_format(floatval($plan->annual_price), 2) }} {{ __('subscription_plans.index.currency') }}</div>
                                                @endif
                                                @if($plan->lifetime_price)
                                                    <div>{{ __('subscription_plans.index.lifetime') }}: {{ number_format(floatval($plan->lifetime_price), 2) }} {{ __('subscription_plans.index.currency') }}</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ $plan->users_count }} {{ __('subscription_plans.index.users') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                                {{ $plan->active_subscriptions_count }} {{ __('subscription_plans.index.active_subscriptions') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($plan->is_active)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    {{ __('subscription_plans.index.statuses.active') }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    {{ __('subscription_plans.index.statuses.inactive') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                                <form action="{{ route('admin.plans.move-up', $plan) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-gray-500 hover:text-gray-700 transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.plans.move-down', $plan) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-gray-500 hover:text-gray-700 transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                                <a href="{{ route('admin.plans.show', $plan) }}" class="text-primary hover:text-blue-900">{{ __('subscription_plans.index.view') }}</a>
                                                <a href="{{ route('admin.plans.edit', $plan) }}" class="text-secondary hover:text-green-900">{{ __('subscription_plans.index.edit') }}</a>

                                                <form action="{{ route('admin.plans.toggle-status', $plan) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="text-accent hover:text-yellow-700">
                                                        {{ $plan->is_active ? __('subscription_plans.index.deactivate') : __('subscription_plans.index.activate') }}
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.plans.toggle-recommended', $plan) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="text-purple-600 hover:text-purple-900 dark:text-purple-400 dark:hover:text-purple-300">
                                                        {{ $plan->recommended ? __('subscription_plans.index.unrecommend') : __('subscription_plans.index.recommend') }}
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" class="inline"
                                                      onsubmit="return confirm('{{ __('subscription_plans.index.confirm_delete') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                        {{ __('subscription_plans.index.delete') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            {{ __('subscription_plans.index.no_plans_registered') }}
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
