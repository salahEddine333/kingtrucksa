<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\PlateType;
use App\Models\VehicleLocomotiveType;
use App\Models\VehiclePlateLetter;
use App\Models\City;
use App\Models\ItemUnit;
use App\Models\GoodType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->user_type === 'company') {
            // Company can see all vehicles of their drivers
            $drivers = Driver::where('user_id', $user->id)->pluck('id');
            $vehicles = Vehicle::whereIn('driver_id', $drivers)
                ->with(['driver', 'plateType'])
                ->get();
        } else {
            // Individual user can see only their vehicle
            $driver = Driver::where('user_id', $user->id)->first();
            $vehicles = $driver ? Vehicle::where('driver_id', $driver->id)
                ->with(['driver', 'plateType'])
                ->get() : collect();
        }

        $total = $user->drivers()->whereHas('vehicles')->count();

        $cities = City::all()->map(fn($city) => [
            'id' => $city->id,
            'name' => $city->{app()->getLocale().'_name'}
        ])->values();
        $units = ItemUnit::all()->map(fn($unit) => [
            'id' => $unit->id,
            'name' => $unit->{app()->getLocale() === 'ar' ? 'name_arabic' : 'name_english'}
        ])->values();
        $goodTypes = GoodType::whereNull('parent_id')->get()->map(fn($type) => [
            'id' => $type->id,
            'name' => $type->getName()
        ])->values();

        return view('vehicles.index', compact('vehicles', 'total', 'cities', 'units', 'goodTypes'));
    }

    public function show(Vehicle $vehicle)
    {
        $this->authorize('view', $vehicle);

        return view('vehicles.show', compact('vehicle'));
    }

    public function create()
    {
        $user = Auth::user();

        // Check if individual user already has a vehicle
        if ($user->user_type === 'individual') {
            $driver = Driver::where('user_id', $user->id)->first();
            if ($driver && $driver->vehicles()->exists()) {
                return redirect()->route('vehicles.index')
                    ->with('error', __('messages.individual_one_vehicle_only'));
            }
        }

        $plateTypes = PlateType::all();
        $plateLetters = VehiclePlateLetter::all();
        $locomotiveTypes = VehicleLocomotiveType::all();

        if ($user->user_type === 'company') {
            $drivers = Driver::where('user_id', $user->id)->get();
        } else {
            $drivers = Driver::where('user_id', $user->id)->get();
        }

        return view('vehicles.create', compact('plateTypes', 'plateLetters', 'drivers', 'locomotiveTypes'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'plate_number' => 'required|string|size:4',
            'plate_right_letter' => 'required|string|size:1',
            'plate_middle_letter' => 'required|string|size:1',
            'plate_left_letter' => 'required|string|size:1',
            'plate_type_id' => 'required|exists:plate_types,id',
            'vehicle_type' => 'nullable|string',
            'vehicle_model' => 'nullable|string',
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_locomotive_type_id' => 'required|exists:vehicle_locomotive_types,id',
        ], [
            'plate_number.required' => __('validation.custom.plate_number.required'),
            'plate_number.string' => __('validation.custom.plate_number.string'),
            'plate_number.size' => __('validation.custom.plate_number.size'),
            'plate_right_letter.required' => __('validation.custom.plate_right_letter.required'),
            'plate_right_letter.string' => __('validation.custom.plate_right_letter.string'),
            'plate_right_letter.size' => __('validation.custom.plate_right_letter.size'),
            'plate_middle_letter.required' => __('validation.custom.plate_middle_letter.required'),
            'plate_middle_letter.string' => __('validation.custom.plate_middle_letter.string'),
            'plate_middle_letter.size' => __('validation.custom.plate_middle_letter.size'),
            'plate_left_letter.required' => __('validation.custom.plate_left_letter.required'),
            'plate_left_letter.string' => __('validation.custom.plate_left_letter.string'),
            'plate_left_letter.size' => __('validation.custom.plate_left_letter.size'),
            'plate_type_id.required' => __('validation.custom.plate_type_id.required'),
            'plate_type_id.exists' => __('validation.custom.plate_type_id.exists'),
            'vehicle_type.string' => __('validation.custom.vehicle_type.string'),
            'vehicle_model.string' => __('validation.custom.vehicle_model.string'),
            'driver_id.required' => __('validation.custom.driver_id.required'),
            'driver_id.exists' => __('validation.custom.driver_id.exists'),
            'vehicle_locomotive_type_id.required' => __('validation.custom.vehicle_locomotive_type_id.required'),
            'vehicle_locomotive_type_id.exists' => __('validation.custom.vehicle_locomotive_type_id.exists'),
        ]);

        // Verify driver belongs to current user
        $driver = Driver::where('id', $request->driver_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $platePlateExists = Vehicle::where('plate_number', $request->plate_number)
            ->where('plate_right_letter', $request->plate_right_letter)
            ->where('plate_middle_letter', $request->plate_middle_letter)
            ->where('plate_left_letter', $request->plate_left_letter)
            ->exists();

        if ($platePlateExists) {
            return back()->with('error', __('messages.vehicle_already_exists'))->withInput();
        }

        // Check individual user vehicle limit
        if ($user->user_type === 'individual' && Vehicle::where('driver_id', $driver->id)->exists()) {
            return back()->with('error', __('messages.individual_one_vehicle_only'));
        }

        Vehicle::create($request->all());

        return redirect()->route('vehicles.index')
            ->with('success', __('messages.vehicle_created_successfully'));
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);

        $plateTypes = PlateType::all();
        $plateLetters = VehiclePlateLetter::all();
        $locomotiveTypes = VehicleLocomotiveType::all();

        $user = Auth::user();
        if ($user->user_type === 'company') {
            $drivers = Driver::where('user_id', $user->id)->get();
        } else {
            $drivers = Driver::where('user_id', $user->id)->get();
        }

        return view('vehicles.edit', compact('vehicle', 'plateTypes', 'plateLetters', 'drivers', 'locomotiveTypes'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);

        $request->validate([
            'plate_number' => 'required|string|size:4',
            'plate_right_letter' => 'required|string|size:1',
            'plate_middle_letter' => 'required|string|size:1',
            'plate_left_letter' => 'required|string|size:1',
            'plate_type_id' => 'required|exists:plate_types,id',
            'vehicle_type' => 'nullable|string',
            'vehicle_model' => 'nullable|string',
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_locomotive_type_id' => 'required|exists:vehicle_locomotive_types,id',
        ],
            [
                'plate_number.required' => __('validation.custom.plate_number.required'),
                'plate_number.string' => __('validation.custom.plate_number.string'),
                'plate_number.size' => __('validation.custom.plate_number.size'),
                'plate_right_letter.required' => __('validation.custom.plate_right_letter.required'),
                'plate_right_letter.string' => __('validation.custom.plate_right_letter.string'),
                'plate_right_letter.size' => __('validation.custom.plate_right_letter.size'),
                'plate_middle_letter.required' => __('validation.custom.plate_middle_letter.required'),
                'plate_middle_letter.string' => __('validation.custom.plate_middle_letter.string'),
                'plate_middle_letter.size' => __('validation.custom.plate_middle_letter.size'),
                'plate_left_letter.required' => __('validation.custom.plate_left_letter.required'),
                'plate_left_letter.string' => __('validation.custom.plate_left_letter.string'),
                'plate_left_letter.size' => __('validation.custom.plate_left_letter.size'),
                'plate_type_id.required' => __('validation.custom.plate_type_id.required'),
                'plate_type_id.exists' => __('validation.custom.plate_type_id.exists'),
                'vehicle_type.string' => __('validation.custom.vehicle_type.string'),
                'vehicle_model.string' => __('validation.custom.vehicle_model.string'),
                'driver_id.required' => __('validation.custom.driver_id.required'),
                'driver_id.exists' => __('validation.custom.driver_id.exists'),
                'vehicle_locomotive_type_id.required' => __('validation.custom.vehicle_locomotive_type_id.required'),
                'vehicle_locomotive_type_id.exists' => __('validation.custom.vehicle_locomotive_type_id.exists'),
            ]);

        // Check if vehicle with same plate already exists (excluding current vehicle)
        $platePlateExists = Vehicle::where('plate_number', $request->plate_number)
            ->where('plate_right_letter', $request->plate_right_letter)
            ->where('plate_middle_letter', $request->plate_middle_letter)
            ->where('plate_left_letter', $request->plate_left_letter)
            ->where('id', '!=', $vehicle->id)
            ->exists();

        if ($platePlateExists) {
            return back()->with('error', __('messages.vehicle_already_exists'))->withInput();
        }

        $vehicle->update($request->all());

        return redirect()->route('vehicles.index')
            ->with('success', __('messages.vehicle_updated_successfully'));
    }

    public function destroy(Vehicle $vehicle)
    {
        $this->authorize('delete', $vehicle);

        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', __('messages.vehicle_deleted_successfully'));
    }
}
