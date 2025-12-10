<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $plans = Plan::withCount(['users', 'activeSubscriptions'])
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function show(Plan $plan)
    {
        $plan->load(['users', 'subscriptions.user']);

        return view('admin.plans.show', compact('plan'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'monthly_price' => (float) str_replace(',', '', $request->monthly_price),
            'annual_price' => (float) str_replace(',', '', $request->annual_price),
            'lifetime_price' => (float) str_replace(',', '', $request->lifetime_price),
        ]);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:plans,slug',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'is_free' => 'boolean',
            'monthly_price' => 'nullable|numeric|min:0',
            'annual_price' => 'nullable|numeric|min:0',
            'lifetime_price' => 'nullable|numeric|min:0',
            'recommended' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();

        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Handle features array
        if ($request->has('features')) {
            $data['features'] = array_filter($request->features, function($feature) {
                return !empty(trim($feature));
            });
        }

        // Set boolean values
        $data['is_free'] = $request->boolean('is_free');
        $data['recommended'] = $request->boolean('recommended');
        $data['is_active'] = $request->boolean('is_active');

        Plan::create($data);

        return redirect()->route('admin.plans.index')
            ->with('success', __('messages.plan_created_successfully'));
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $request->merge([
            'monthly_price' => (float) str_replace(',', '', $request->monthly_price),
            'annual_price' => (float) str_replace(',', '', $request->annual_price),
            'lifetime_price' => (float) str_replace(',', '', $request->lifetime_price),
        ]);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:plans,slug,' . $plan->id,
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'is_free' => 'boolean',
            'monthly_price' => 'nullable|numeric|min:0',
            'annual_price' => 'nullable|numeric|min:0',
            'lifetime_price' => 'nullable|numeric|min:0',
            'recommended' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();

        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Handle features array
        if ($request->has('features')) {
            $data['features'] = array_filter($request->features, function($feature) {
                return !empty(trim($feature));
            });
        } else {
            $data['features'] = [];
        }

        // Set boolean values
        $data['is_free'] = $request->boolean('is_free');
        $data['recommended'] = $request->boolean('recommended');
        $data['is_active'] = $request->boolean('is_active');

        $plan->update($data);

        return redirect()->route('admin.plans.index')
            ->with('success', __('messages.plan_updated_successfully'));
    }

    public function destroy(Plan $plan)
    {
        // Check if plan has active subscriptions
        if ($plan->activeSubscriptions()->exists()) {
            return back()->with('error', __('messages.cannot_delete_plan_active_subscriptions'));
        }

        // Check if plan has users
        if ($plan->users()->exists()) {
            return back()->with('error', __('messages.cannot_delete_plan_with_users'));
        }

        $plan->delete();

        return redirect()->route('admin.plans.index')
            ->with('success', __('messages.plan_deleted_successfully'));
    }

    public function toggleStatus(Plan $plan)
    {
        $plan->update(['is_active' => !$plan->is_active]);

        $message = $plan->is_active ? __('messages.plan_activated_successfully') : __('messages.plan_deactivated_successfully');
        return back()->with('success', $message);
    }

    public function toggleRecommended(Plan $plan)
    {
        // If setting as recommended, remove recommended from other plans
        if (!$plan->recommended) {
            Plan::where('recommended', true)->update(['recommended' => false]);
        }

        $plan->update(['recommended' => !$plan->recommended]);

        $message = $plan->recommended ? __('messages.plan_set_recommended_successfully') : __('messages.plan_unset_recommended_successfully');
        return back()->with('success', $message);
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'plans' => 'required|array',
            'plans.*.id' => 'required|exists:plans,id',
            'plans.*.order' => 'required|integer|min:0'
        ]);

        foreach ($request->plans as $planData) {
            Plan::find($planData['id'])->update(['sort_order' => $planData['order']]);
        }

        return response()->json(['success' => true, 'message' => __('messages.plan_order_updated_successfully')]);
    }

    public function moveUp(Plan $plan)
    {
        $previousPlan = Plan::where('sort_order', '<', $plan->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previousPlan) {
            $tempOrder = $plan->sort_order;
            $plan->update(['sort_order' => $previousPlan->sort_order]);
            $previousPlan->update(['sort_order' => $tempOrder]);
        }

        return back()->with('success', __('messages.plan_order_updated_successfully'));
    }

    public function moveDown(Plan $plan)
    {
        $nextPlan = Plan::where('sort_order', '>', $plan->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($nextPlan) {
            $tempOrder = $plan->sort_order;
            $plan->update(['sort_order' => $nextPlan->sort_order]);
            $nextPlan->update(['sort_order' => $tempOrder]);
        }

        return back()->with('success', __('messages.plan_order_updated_successfully'));
    }
}
