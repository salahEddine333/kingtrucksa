<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $drivers = Driver::with(['user'])->paginate(15);
        return view('admin.drivers.index', compact('drivers'));
    }

    public function show(Driver $driver)
    {
        $driver->load(['user']);
        return view('admin.drivers.show', compact('driver'));
    }

    public function create()
    {
        $users = User::where('user_type', 'company')->get();
        $drivers = Driver::all();
        return view('admin.drivers.create', compact('users', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:1000',
            'id_number' => 'nullable|string|max:12',
            'version_number' => 'required|integer',
            'driver_phone' => 'required|string|max:100',
            'driver_note' => 'nullable|string|max:1000',
            'driver_city' => 'nullable|string|max:1000',
            'user_id' => 'required|exists:users,id',
        ]);

        Driver::create($validated);

        return redirect()->route('admin.drivers.index')->with('success', __('messages.driver_created_successfully'));
    }

    public function edit(Driver $driver)
    {
        $users = User::all();
        return view('admin.drivers.edit', compact('driver', 'users'));
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:1000',
            'id_number' => 'nullable|string|max:12',
            'version_number' => 'required|integer',
            'driver_phone' => 'required|string|max:100',
            'driver_note' => 'nullable|string|max:1000',
            'driver_city' => 'nullable|string|max:1000',
            'user_id' => 'required|exists:users,id',
        ]);

        $driver->update($validated);

        return redirect()->route('admin.drivers.index')->with('success', __('messages.driver_updated_successfully'));
    }

    public function destroy(Driver $driver)
    {
        // Check if driver has child drivers
        if ($driver->childDrivers()->count() > 0) {
            return redirect()->route('admin.drivers.index')->with('error', __('messages.cannot_delete_driver_with_children'));
        }

        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', __('messages.driver_deleted_successfully'));
    }
}
