<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Vehicle;
use App\Models\Waybill;
use App\Services\DocumentUsageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $documentUsageService;

    public function __construct(DocumentUsageService $documentUsageService)
    {
        $this->middleware('auth');
        $this->documentUsageService = $documentUsageService;
    }

    public function index()
    {
        $user = Auth::user();
        $userTrips = Trip::with(['vehicle', 'driver', 'extraDriver'])
            ->where('user_id', Auth::id())
            ->latest();

        $recentTrips = $userTrips->limit(3)
            ->get();

        $totalTrips = $userTrips->count();

        $totalDrivers = $user->drivers()->count();

        $totalVehicles = Vehicle::latest()->whereIn('driver_id', $user->drivers()->pluck('id')->toArray())->count();

        $documentUsage = $this->documentUsageService->getUserDocumentUsage($user);

        $user->load('plan', 'profile');

        return view('dashboard', compact('user', 'recentTrips', 'totalTrips', 'totalDrivers', 'totalVehicles', 'documentUsage'));
    }
}
