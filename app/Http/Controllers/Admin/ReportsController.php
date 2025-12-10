<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\User;
use App\Models\UserSubscription;
use App\Models\Transaction;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $data = [
            'stats' => $this->getKeyStatistics(),
            'subscriptions' => $this->getSubscriptionStats(),
            'users' => $this->getUserStats(),
            'trips' => $this->getTripStats(),
            'revenue' => $this->getRevenueStats(),
            'vehicles' => $this->getVehicleStats(),
            'drivers' => $this->getDriverStats(),
        ];

        return view('admin.reports.index', compact('data'));
    }

    private function getKeyStatistics()
    {
        return [
            'total_users' => User::count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'total_trips' => Trip::count(),
            'total_drivers' => Driver::count(),
            'total_vehicles' => Vehicle::count(),
            'total_revenue' => Transaction::where('status', 'completed')->sum('amount'),
        ];
    }

    private function getSubscriptionStats()
    {
        $plans = \App\Models\Plan::withCount('subscriptions')->get();

        return [
            'by_plan' => $plans->map(fn($plan) => [
                'name' => $plan->name,
                'count' => $plan->subscriptions_count,
            ]),
            'total_active' => UserSubscription::where('status', 'active')->count(),
            'total_expired' => UserSubscription::where('status', 'expired')->count(),
            'total_cancelled' => UserSubscription::where('status', 'cancelled')->count(),
        ];
    }

    private function getUserStats()
    {
        $registrationsByMonth = User::selectRaw('DATE_FORMAT(created_at, \'%Y-%m\') as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return [
            'total' => User::count(),
            'individuals' => User::where('user_type', 'individual')->count(),
            'companies' => User::where('user_type', 'company')->count(),
            'registrations_by_month' => $registrationsByMonth,
        ];
    }

    private function getTripStats()
    {
        $statuses = Trip::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        return [
            'total' => Trip::count(),
            'pending' => Trip::where('status', 'pending')->count(),
            'in_transit' => Trip::where('status', 'in_transit')->count(),
            'delivered' => Trip::where('status', 'delivered')->count(),
            'cancelled' => Trip::where('status', 'cancelled')->count(),
            'by_status' => $statuses,
        ];
    }

    private function getRevenueStats()
    {
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $revenueByDay = Transaction::where('status', 'completed')
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return [
            'total_revenue' => Transaction::where('status', 'completed')->sum('amount'),
            'this_month' => Transaction::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'this_year' => Transaction::where('status', 'completed')
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'by_day' => $revenueByDay,
        ];
    }

    private function getVehicleStats()
    {
        return [
            'total' => Vehicle::count(),
            'active_vehicles' => Vehicle::whereHas('driver', function($q) {
                $q->whereHas('user', function($q2) {
                    $q2->whereNotNull('phone_verified_at');
                });
            })->count(),
        ];
    }

    private function getDriverStats()
    {
        return [
            'total' => Driver::count(),
            'active' => Driver::whereHas('user', function($q) {
                $q->whereNotNull('phone_verified_at');
            })->count(),
        ];
    }

    public function export(Request $request)
    {
        $data = $this->index();
        $fileName = 'reports_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = array(
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        );

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Key Statistics Report - ' . date('Y-m-d H:i')]);
            fputcsv($file, []);

            fputcsv($file, ['Metric', 'Value']);
            foreach ($data['data']['stats'] as $key => $value) {
                fputcsv($file, [ucfirst(str_replace('_', ' ', $key)), $value]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
