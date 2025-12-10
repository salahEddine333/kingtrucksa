<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GoodType;
use Illuminate\Http\Request;

class GoodTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $parentTypes = GoodType::whereNull('parent_id')->with('children')->paginate(15);
        return view('admin.good-types.index', compact('parentTypes'));
    }

    public function create()
    {
        $parentTypes = GoodType::whereNull('parent_id')->get();
        return view('admin.good-types.create', compact('parentTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bayan_id' => 'nullable|integer',
            'name_en' => 'nullable|string|max:255',
            'name_ar' => 'required|string|max:255',
            'name_hi' => 'nullable|string|max:255',
            'name_fa' => 'nullable|string|max:255',
            'name_ur' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:good_types,id',
        ]);

        if ($validated['parent_id']) {
            $parent = GoodType::find($validated['parent_id']);
            if ($parent && $parent->bayan_id) {
                $validated['bayan_id'] = $parent->bayan_id;
            }
        }

        GoodType::create($validated);

        return redirect()->route('admin.good-types.index')
            ->with('success', __('messages.good_type_created_successfully'));
    }

    public function show(GoodType $goodType)
    {
        $goodType->load(['children']);
        return view('admin.good-types.show', compact('goodType'));
    }

    public function edit(GoodType $goodType)
    {
        $parentTypes = GoodType::whereNull('parent_id')->where('id', '!=', $goodType->id)->get();
        return view('admin.good-types.edit', compact('goodType', 'parentTypes'));
    }

    public function update(Request $request, GoodType $goodType)
    {
        $validated = $request->validate([
            'bayan_id' => 'nullable|integer',
            'name_en' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'name_hi' => 'nullable|string|max:255',
            'name_fa' => 'nullable|string|max:255',
            'name_ur' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:good_types,id',
        ]);

        if ($validated['parent_id'] ?? null) {
            $parent = GoodType::find($validated['parent_id']);
            if ($parent && $parent->bayan_id) {
                $validated['bayan_id'] = $parent->bayan_id;
            }
        }

        $goodType->update($validated);

        return redirect()->route('admin.good-types.index')
            ->with('success', __('messages.good_type_updated_successfully'));
    }

    public function destroy(GoodType $goodType)
    {
        if ($goodType->children()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete good type with child types.');
        }

        $goodType->delete();

        return redirect()->route('admin.good-types.index')
            ->with('success', __('messages.good_type_deleted_successfully'));
    }
}
