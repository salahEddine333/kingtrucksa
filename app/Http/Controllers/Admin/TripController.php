<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $query = Trip::with(['vehicle.driver.user', 'driver.user', 'user']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('received_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('received_date', '<=', $request->to_date);
        }
//        dd($query->toRawSql());
        $trips = $query->paginate(20);
        $statuses = ['pending', 'in_transit', 'delivered', 'cancelled'];

        return view('admin.trips.index', compact('trips', 'statuses'));
    }

    public function show(Trip $trip)
    {
        $trip->load(['vehicle.driver.user', 'driver.user', 'user', 'waybills']);
        return view('admin.trips.show', compact('trip'));
    }

    public function edit(Trip $trip)
    {
        $trip->load(['vehicle', 'driver', 'user']);
        $drivers = Driver::with('user')->get();
        $vehicles = Vehicle::with(['driver.user'])->get();
        $statuses = ['pending', 'in_transit', 'delivered', 'cancelled'];

        return view('admin.trips.edit', compact('trip', 'drivers', 'vehicles', 'statuses'));
    }

    public function update(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_transit,delivered,cancelled',
            'notes' => 'nullable|string|max:1000',
            'expected_delivery_date' => 'nullable|date',
            'actual_delivery_date' => 'nullable|date',
        ]);

        $trip->update($validated);

        return redirect()->route('admin.trips.show', $trip)->with('success', __('messages.trip_updated_successfully'));
    }

    public function destroy(Trip $trip)
    {
        $trip->delete();
        return redirect()->route('admin.trips.index')->with('success', __('messages.trip_deleted_successfully'));
    }

    public function export(Request $request)
    {
        $query = Trip::with(['vehicle.driver.user', 'driver.user', 'user']);

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $trips = $query->get();

        $fileName = 'trips_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = array(
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        );

        $callback = function() use ($trips) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Trip ID', 'User', 'Driver', 'Vehicle', 'Status', 'Received Date', 'Expected Delivery', 'Actual Delivery', 'Waybills Count']);

            foreach ($trips as $trip) {
                fputcsv($file, [
                    $trip->id,
                    $trip->user?->name ?? 'N/A',
                    $trip->driver?->name ?? 'N/A',
                    $trip->vehicle?->getFullPlateNumberAttribute() ?? 'N/A',
                    $trip->status,
                    $trip->received_date?->format('Y-m-d') ?? 'N/A',
                    $trip->expected_delivery_date?->format('Y-m-d') ?? 'N/A',
                    $trip->actual_delivery_date?->format('Y-m-d') ?? 'N/A',
                    $trip->waybills()->count(),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
