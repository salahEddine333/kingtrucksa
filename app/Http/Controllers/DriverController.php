<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class   DriverController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        // Only company users can manage multiple drivers
        if ($user->user_type !== 'company') {
            return redirect()->route('dashboard')->with('error', __('messages.access_denied_company_only'));
        }

        $drivers = $user->drivers()->paginate(10);

        $activeCount = $user->drivers()->where('status', 'active')->count();
        $inactiveCount = $user->drivers()->where('status', 'inactive')->count();

        return view('drivers.index', compact('drivers', 'activeCount', 'inactiveCount'));
    }

    public function show(Driver $driver)
    {
        $user = Auth::user();

        // Check if user owns this driver
        if ($driver->user_id !== $user->id) {
            abort(403, __('messages.unauthorized_access'));
        }

        return view('drivers.show', compact('driver'));
    }

    public function create()
    {
        $user = Auth::user();

        // Only company users can add drivers
        if ($user->user_type !== 'company') {
            return redirect()->route('dashboard')->with('error', __('messages.access_denied_company_add_drivers'));
        }

        // Check if user can add more drivers based on plan
        if (!$user->canAddMoreDrivers()) {
            return redirect()->route('drivers.index')->with('error', __('messages.max_drivers_reached'));
        }

        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Only company users can add drivers
        if ($user->user_type !== 'company') {
            return redirect()->route('dashboard')->with('error', __('messages.access_denied'));
        }

        // Check if user can add more drivers
        if (!$user->canAddMoreDrivers()) {
            return redirect()->route('drivers.index')->with('error', __('messages.max_drivers_reached'));
        }

        $validated = $request->validate([
            'name' => 'required|string|max:1000',
            'id_number' => 'nullable|string|max:12',
            'version_number' => 'required|integer',
            'driver_phone' => 'required|string|max:100',
            'driver_note' => 'nullable|string|max:1000',
            'driver_city' => 'nullable|string|max:1000',
        ], [
            'name.required' => __('validation.custom.name.required'),
            'name.string' => __('validation.custom.name.string'),
            'name.max' => __('validation.custom.name.max'),
            'id_number.string' => __('validation.custom.id_number.string'),
            'id_number.max' => __('validation.custom.id_number.max'),
            'version_number.required' => __('validation.custom.version_number.required'),
            'version_number.integer' => __('validation.custom.version_number.integer'),
            'driver_phone.required' => __('validation.custom.driver_phone.required'),
            'driver_phone.string' => __('validation.custom.driver_phone.string'),
            'driver_phone.max' => __('validation.custom.driver_phone.max'),
            'driver_note.string' => __('validation.custom.driver_note.string'),
            'driver_note.max' => __('validation.custom.driver_note.max'),
            'driver_city.string' => __('validation.custom.driver_city.string'),
            'driver_city.max' => __('validation.custom.driver_city.max'),
        ]);

        $validated['user_id'] = $user->id;

        Driver::create($validated);

        return redirect()->route('drivers.index')->with('success', __('messages.driver_created_successfully'));
    }

    public function edit(Driver $driver)
    {
        $user = Auth::user();

        // Check if user owns this driver
        if ($driver->user_id !== $user->id) {
            abort(403, __('messages.unauthorized_access'));
        }

        // Only company users can edit drivers (except their own default driver)
        if ($user->user_type !== 'company') {
            return redirect()->route('dashboard')->with('error', __('messages.access_denied'));
        }

        $availableParentDrivers = $user->drivers()->where('id', '!=', $driver->id)->get();

        return view('drivers.edit', compact('driver', 'availableParentDrivers'));
    }

    public function update(Request $request, Driver $driver)
    {
        $user = Auth::user();

        // Check if user owns this driver
        if ($driver->user_id !== $user->id) {
            abort(403, __('messages.unauthorized_access'));
        }

        // Only company users can edit drivers
        if ($user->user_type !== 'company') {
            return redirect()->route('dashboard')->with('error', __('messages.access_denied'));
        }

        $validated = $request->validate([
            'name' => 'required|string|max:1000',
            'id_number' => 'nullable|string|max:12',
            'version_number' => 'required|integer',
            'driver_phone' => 'required|string|max:100',
            'driver_note' => 'nullable|string|max:1000',
            'driver_city' => 'nullable|string|max:1000',
        ], [
            'name.required' => __('validation.custom.name.required'),
            'name.string' => __('validation.custom.name.string'),
            'name.max' => __('validation.custom.name.max'),
            'id_number.string' => __('validation.custom.id_number.string'),
            'id_number.max' => __('validation.custom.id_number.max'),
            'version_number.required' => __('validation.custom.version_number.required'),
            'version_number.integer' => __('validation.custom.version_number.integer'),
            'driver_phone.required' => __('validation.custom.driver_phone.required'),
            'driver_phone.string' => __('validation.custom.driver_phone.string'),
            'driver_phone.max' => __('validation.custom.driver_phone.max'),
            'driver_note.string' => __('validation.custom.driver_note.string'),
            'driver_note.max' => __('validation.custom.driver_note.max'),
            'driver_city.string' => __('validation.custom.driver_city.string'),
            'driver_city.max' => __('validation.custom.driver_city.max'),
        ]);

        $driver->update($validated);

        return redirect()->route('drivers.index')->with('success', __('messages.driver_updated_successfully'));
    }

    public function destroy(Driver $driver)
    {
        $user = Auth::user();

        // Check if user owns this driver
        if ($driver->user_id !== $user->id) {
            abort(403, __('messages.unauthorized_access'));
        }

        // Only company users can delete drivers
        if ($user->user_type !== 'company') {
            return redirect()->route('dashboard')->with('error', __('messages.access_denied'));
        }

        $driver->delete();

        return redirect()->route('drivers.index')->with('success', __('messages.driver_deleted_successfully'));
    }

    public function toggleStatus(Driver $driver)
    {
        $user = Auth::user();

        // Check if user owns this driver
        if ($driver->user_id !== $user->id) {
            abort(403, __('messages.unauthorized_access'));
        }

        // Only company users can toggle driver status
        if ($user->user_type !== 'company') {
            return redirect()->route('dashboard')->with('error', __('messages.access_denied'));
        }

        $newStatus = $driver->status === 'active' ? 'inactive' : 'active';
        $driver->update(['status' => $newStatus]);

        $message = $newStatus === 'active'
            ? __('messages.driver_activated_successfully')
            : __('messages.driver_deactivated_successfully');

        return redirect()->route('drivers.index')->with('success', $message);
    }
}
