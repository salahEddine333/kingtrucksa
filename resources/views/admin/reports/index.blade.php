@extends('layouts.admin')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('reports.reports_analytics') }}</h1>
                <p class="mt-2 text-sm text-gray-600">{{ __('reports.comprehensive_stats') }}</p>
            </div>
            <a href="{{ route('admin.reports.export') }}" class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                {{ __('reports.export_report') }}
            </a>
        </div>

        <!-- Key Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ __('reports.total_users') }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $data['stats']['total_users'] }}</p>
                    </div>
                    <div class="text-4xl text-blue-500">👥</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ __('reports.active_subscriptions') }}</p>
                        <p class="mt-2 text-3xl font-bold text-green-600">{{ $data['stats']['active_subscriptions'] }}</p>
                    </div>
                    <div class="text-4xl text-green-500">✓</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ __('reports.total_trips') }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $data['stats']['total_trips'] }}</p>
                    </div>
                    <div class="text-4xl text-orange-500">🚚</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ __('reports.total_drivers') }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $data['stats']['total_drivers'] }}</p>
                    </div>
                    <div class="text-4xl text-purple-500">👨</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ __('reports.total_vehicles') }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $data['stats']['total_vehicles'] }}</p>
                    </div>
                    <div class="text-4xl text-red-500">🚛</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ __('reports.total_revenue') }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">ر.س{{ number_format($data['stats']['total_revenue'], 2) }}</p>
                    </div>
                    <div class="text-4xl text-yellow-500">💰</div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Subscription Status Pie Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('reports.subscription_status') }}</h2>
                <div style="position: relative; height: 300px;">
                    <canvas id="subscriptionStatusChart"></canvas>
                </div>
            </div>

            <!-- Subscriptions by Plan Doughnut Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('reports.subscriptions_by_plan') }}</h2>
                <div style="position: relative; height: 300px;">
                    <canvas id="subscriptionsByPlanChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Revenue and Trends -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Revenue Trend Line Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('reports.revenue_trend_30days') }}</h2>
                <div style="position: relative; height: 300px;">
                    <canvas id="revenueTrendChart"></canvas>
                </div>
            </div>

            <!-- Trip Status Bar Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('reports.trip_status_breakdown') }}</h2>
                <div style="position: relative; height: 300px;">
                    <canvas id="tripStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- User Breakdown and Registration Trends -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- User Breakdown Doughnut Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('reports.user_breakdown') }}</h2>
                <div style="position: relative; height: 300px;">
                    <canvas id="userBreakdownChart"></canvas>
                </div>
            </div>

            <!-- User Registration Trend Line Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('reports.registration_trend_12months') }}</h2>
                <div style="position: relative; height: 300px;">
                    <canvas id="registrationTrendChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script>
        const chartColors = {
            primary: '#3B82F6',
            success: '#10B981',
            warning: '#F59E0B',
            danger: '#EF4444',
            purple: '#8B5CF6',
            indigo: '#6366F1',
        };

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: { size: 12 },
                        boxPadding: 10
                    }
                }
            }
        };

        // Subscription Status Pie Chart
        const subscriptionStatusCtx = document.getElementById('subscriptionStatusChart').getContext('2d');
        new Chart(subscriptionStatusCtx, {
            type: 'pie',
            data: {
                labels: ['{{ __('reports.active') }}', '{{ __('reports.expired') }}', '{{ __('reports.cancelled') }}'],
                datasets: [{
                    data: [{{ $data['subscriptions']['total_active'] }}, {{ $data['subscriptions']['total_expired'] }}, {{ $data['subscriptions']['total_cancelled'] }}],
                    backgroundColor: [chartColors.success, chartColors.warning, chartColors.danger],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    ...commonOptions.plugins,
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed;
                            }
                        }
                    }
                }
            }
        });

        // Subscriptions by Plan Doughnut Chart
        const planLabels = {!! json_encode($data['subscriptions']['by_plan']->pluck('name')) !!};
        const planData = {!! json_encode($data['subscriptions']['by_plan']->pluck('count')) !!};
        const planColors = [chartColors.primary, chartColors.indigo, chartColors.purple, chartColors.success];

        const subscriptionsPlanCtx = document.getElementById('subscriptionsByPlanChart').getContext('2d');
        new Chart(subscriptionsPlanCtx, {
            type: 'doughnut',
            data: {
                labels: planLabels,
                datasets: [{
                    data: planData,
                    backgroundColor: planColors.slice(0, planLabels.length),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: commonOptions
        });

        // Revenue Trend Line Chart (30 days)
        const revenueLabels = {!! json_encode($data['revenue']['by_day']->pluck('date')) !!};
        const revenueValues = {!! json_encode($data['revenue']['by_day']->pluck('total')) !!};

        const revenueTrendCtx = document.getElementById('revenueTrendChart').getContext('2d');
        new Chart(revenueTrendCtx, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: '{{ __('reports.daily_revenue') }}',
                    data: revenueValues,
                    borderColor: chartColors.primary,
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: chartColors.primary,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'ر.س' + value;
                            }
                        }
                    }
                }
            }
        });

        // Trip Status Bar Chart
        const tripStatuses = ['{{ __('reports.pending') }}', '{{ __('reports.in_transit') }}', '{{ __('reports.delivered') }}', '{{ __('reports.cancelled') }}'];
        const tripData = [{{ $data['trips']['pending'] }}, {{ $data['trips']['in_transit'] }}, {{ $data['trips']['delivered'] }}, {{ $data['trips']['cancelled'] }}];
        const tripColors = [chartColors.warning, chartColors.primary, chartColors.success, chartColors.danger];

        const tripStatusCtx = document.getElementById('tripStatusChart').getContext('2d');
        new Chart(tripStatusCtx, {
            type: 'bar',
            data: {
                labels: tripStatuses,
                datasets: [{
                    label: '{{ __('reports.number_of_trips') }}',
                    data: tripData,
                    backgroundColor: tripColors,
                    borderRadius: 4,
                    borderWidth: 0
                }]
            },
            options: {
                ...commonOptions,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });

        // User Breakdown Doughnut Chart
        const userBreakdownCtx = document.getElementById('userBreakdownChart').getContext('2d');
        new Chart(userBreakdownCtx, {
            type: 'doughnut',
            data: {
                labels: ['{{ __('reports.individuals') }}', '{{ __('reports.companies') }}'],
                datasets: [{
                    data: [{{ $data['users']['individuals'] }}, {{ $data['users']['companies'] }}],
                    backgroundColor: [chartColors.primary, chartColors.success],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: commonOptions
        });

        // User Registration Trend Line Chart (12 months)
        const registrationMonths = {!! json_encode($data['users']['registrations_by_month']->pluck('month')) !!};
        const registrationCounts = {!! json_encode($data['users']['registrations_by_month']->pluck('count')) !!};

        const registrationTrendCtx = document.getElementById('registrationTrendChart').getContext('2d');
        new Chart(registrationTrendCtx, {
            type: 'line',
            data: {
                labels: registrationMonths,
                datasets: [{
                    label: '{{ __('reports.new_registrations') }}',
                    data: registrationCounts,
                    borderColor: chartColors.success,
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: chartColors.success,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
