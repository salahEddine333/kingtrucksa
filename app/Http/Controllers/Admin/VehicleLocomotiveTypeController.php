<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleLocomotiveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleLocomotiveTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $locomotiveTypes = VehicleLocomotiveType::paginate(15);
        return view('admin.vehicle-locomotive-types.index', compact('locomotiveTypes'));
    }

    public function create()
    {
        return view('admin.vehicle-locomotive-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_en' => 'nullable|string|max:255',
            'name_ar' => 'required|string|max:255|unique:vehicle_locomotive_types,name_ar',
            'name_hi' => 'nullable|string|max:255',
            'name_fa' => 'nullable|string|max:255',
            'name_ur' => 'nullable|string|max:255',

            'category_en' => 'nullable|string|max:255',
            'category_ar' => 'required|string|max:255|unique:vehicle_locomotive_types,category_ar',
            'category_hi' => 'nullable|string|max:255',
            'category_fa' => 'nullable|string|max:255',
            'category_ur' => 'nullable|string|max:255',
        ]);

        VehicleLocomotiveType::create($validated);

        return redirect()->route('admin.vehicle-locomotive-types.index')
            ->with('success', __('messages.locomotive_type_created_successfully'));
    }

    public function show(VehicleLocomotiveType $vehicleLocomotiveType)
    {
        return view('admin.vehicle-locomotive-types.show', compact('vehicleLocomotiveType'));
    }

    public function edit(VehicleLocomotiveType $vehicleLocomotiveType)
    {
        return view('admin.vehicle-locomotive-types.edit', compact('vehicleLocomotiveType'));
    }

    public function update(Request $request, VehicleLocomotiveType $vehicleLocomotiveType)
    {
        $validated = $request->validate([
            'name_en' => 'nullable|string|max:255',
            'name_ar' => 'required|string|max:255|unique:vehicle_locomotive_types,name_ar,' . $vehicleLocomotiveType->id,
            'name_hi' => 'nullable|string|max:255',
            'name_fa' => 'nullable|string|max:255',
            'name_ur' => 'nullable|string|max:255',

            'category_en' => 'nullable|string|max:255',
            'category_ar' => 'required|string|max:255|unique:vehicle_locomotive_types,category_ar,' . $vehicleLocomotiveType->id,
            'category_hi' => 'nullable|string|max:255',
            'category_fa' => 'nullable|string|max:255',
            'category_ur' => 'nullable|string|max:255',
        ]);

        $vehicleLocomotiveType->update($validated);

        return redirect()->route('admin.vehicle-locomotive-types.index')
            ->with('success', __('messages.locomotive_type_updated_successfully'));
    }

    public function destroy(VehicleLocomotiveType $vehicleLocomotiveType)
    {
        $vehicleLocomotiveType->delete();

        return redirect()->route('admin.vehicle-locomotive-types.index')
            ->with('success', __('messages.locomotive_type_deleted_successfully'));
    }

    public function importView()
    {
        return view('admin.vehicle-locomotive-types.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $file = $request->file('file');
            $filePath = $file->store('temp');
            $fullPath = storage_path('app/' . $filePath);

            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fullPath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            DB::beginTransaction();

            $imported = 0;
            $errors = [];
            $skipped = 0;

            foreach ($rows as $index => $row) {
                if ($index === 0) {
                    continue;
                }

                if (!isset($row[0]) || !isset($row[1]) || (empty($row[0]) && empty($row[1]))) {
                    continue;
                }

                $category = trim($row[0] ?? '');
                $type = trim($row[1] ?? '');

                if (empty($category) || empty($type)) {
                    $errors[] = "Row " . ($index + 1) . ": Category and Type are required";
                    continue;
                }

                try {
                    $existingCategoryAr = VehicleLocomotiveType::where('category_ar', $category)->first();
                    $existingNameAr = VehicleLocomotiveType::where('name_ar', $type)->first();

                    if ($existingCategoryAr && $existingNameAr && $existingCategoryAr->id === $existingNameAr->id) {
                        $skipped++;
                        continue;
                    }

                    VehicleLocomotiveType::create([
                        'category_ar' => $category,
                        'name_ar' => $type,
                        'category_en' => $category,
                        'name_en' => $type,
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 1) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            unlink($fullPath);

            $message = "Imported: $imported records";
            if ($skipped > 0) {
                $message .= ", Skipped: $skipped duplicates";
            }
            if (!empty($errors)) {
                $message .= ". Errors: " . implode('; ', array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= " (" . (count($errors) - 5) . " more errors)";
                }
                return redirect()->route('admin.vehicle-locomotive-types.index')
                    ->with('warning', $message);
            }

            return redirect()->route('admin.vehicle-locomotive-types.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            if (isset($fullPath) && file_exists($fullPath)) {
                unlink($fullPath);
            }
            return back()->withInput()->with('error', __('messages.import_failed', ['error' => $e->getMessage()]));
        }
    }
}
