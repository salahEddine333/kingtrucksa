<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\Admin;

class DashboardController extends Controller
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
            'total_admins' => Admin::count(),
            'free_users' => User::whereHas('plan', function($query) {
                $query->where('is_free', true);
            })->count(),
        ];

        $recent_users = User::with('plan')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_users'));
    }
}