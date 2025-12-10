<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\PlateType;
use App\Models\VehiclePlateLetter;
use App\Models\VehicleLocomotiveType;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $query = Vehicle::with(['driver.user', 'plateType']);

        if (request()->has('search') && request('search') !== '') {
            $search = request('search');
            $query->whereHas('driver', function ($q) use ($search) {
                $q->where('id_number', 'like', "%{$search}%")
                    ->orWhere('driver_phone', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->paginate(15);
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['driver.user', 'plateType']);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function create()
    {
        $drivers = Driver::with('user')->get();
        $plateTypes = PlateType::all();
        $plateLetters = VehiclePlateLetter::all();
        $locomotiveTypes = VehicleLocomotiveType::all();
        return view('admin.vehicles.create', compact('drivers', 'plateTypes', 'plateLetters', 'locomotiveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:1000',
            'plate_right_letter' => 'required|string|max:1',
            'plate_middle_letter' => 'required|string|max:1',
            'plate_left_letter' => 'required|string|max:1',
            'plate_type_id' => 'required|exists:plate_types,id',
            'vehicle_type' => 'nullable|string|max:255',
            'vehicle_model' => 'nullable|string|max:255',
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_locomotive_type_id' => 'required|exists:vehicle_locomotive_types,id',
        ]);

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')->with('success', __('messages.vehicle_created_successfully'));
    }

    public function edit(Vehicle $vehicle)
    {
        $drivers = Driver::with('user')->get();
        $plateTypes = PlateType::all();
        $plateLetters = VehiclePlateLetter::all();
        $locomotiveTypes = VehicleLocomotiveType::all();
        return view('admin.vehicles.edit', compact('vehicle', 'drivers', 'plateTypes', 'plateLetters', 'locomotiveTypes'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:1000',
            'plate_right_letter' => 'required|string|max:1',
            'plate_middle_letter' => 'required|string|max:1',
            'plate_left_letter' => 'required|string|max:1',
            'plate_type_id' => 'required|exists:plate_types,id',
            'vehicle_type' => 'nullable|string|max:255',
            'vehicle_model' => 'nullable|string|max:255',
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_locomotive_type_id' => 'required|exists:vehicle_locomotive_types,id',
        ]);

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')->with('success', __('messages.vehicle_updated_successfully'));
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')->with('success', __('messages.vehicle_deleted_successfully'));
    }
}
