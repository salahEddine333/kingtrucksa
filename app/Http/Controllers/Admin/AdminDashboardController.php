<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\Admin;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_plans' => Plan::count(),
            'free_users' => User::whereHas('plan', function($q) {
                $q->where('is_free', true);
            })->count(),
            'paid_users' => User::whereHas('plan', function($q) {
                $q->where('is_free', false);
            })->count(),
        ];

        $recent_users = User::with('plan')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_users'));
    }
}
