<?php

namespace App\Http\Controllers;

use App\Models\UserSubscription;
use Illuminate\Http\Request;

class UserSubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = UserSubscription::all();
        return view('subscriptions.index', compact('subscriptions'));
    }

    public function show(UserSubscription $subscription)
    {
        return view('subscriptions.show', compact('subscription'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'status' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'billing_cycle' => 'required|string',
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'meta_data' => 'nullable|json',
        ], [
            'user_id.required' => __('validation.custom.user_id.required'),
            'user_id.exists' => __('validation.custom.user_id.exists'),
            'plan_id.required' => __('validation.custom.plan_id.required'),
            'plan_id.exists' => __('validation.custom.plan_id.exists'),
            'status.required' => __('validation.custom.status.required'),
            'status.string' => __('validation.custom.status.string'),
            'start_date.required' => __('validation.custom.start_date.required'),
            'start_date.date' => __('validation.custom.start_date.date'),
            'end_date.date' => __('validation.custom.end_date.date'),
            'end_date.after_or_equal' => __('validation.custom.end_date.after_or_equal'),
            'billing_cycle.required' => __('validation.custom.billing_cycle.required'),
            'billing_cycle.string' => __('validation.custom.billing_cycle.string'),
            'amount_paid.required' => __('validation.custom.amount_paid.required'),
            'amount_paid.numeric' => __('validation.custom.amount_paid.numeric'),
            'amount_paid.min' => __('validation.custom.amount_paid.min'),
            'payment_method.string' => __('validation.custom.payment_method.string'),
            'transaction_id.string' => __('validation.custom.transaction_id.string'),
            'meta_data.json' => __('validation.custom.meta_data.json'),
        ]);

        UserSubscription::create($request->all());

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription created successfully.');
    }

    public function update(Request $request, UserSubscription $subscription)
    {
        $request->validate([
            'status' => 'required|string',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'billing_cycle' => 'required|string',
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'meta_data' => 'nullable|json',
        ], [
            'status.required' => __('validation.custom.status.required'),
            'status.string' => __('validation.custom.status.string'),
            'end_date.date' => __('validation.custom.end_date.date'),
            'end_date.after_or_equal' => __('validation.custom.end_date.after_or_equal'),
            'billing_cycle.required' => __('validation.custom.billing_cycle.required'),
            'billing_cycle.string' => __('validation.custom.billing_cycle.string'),
            'amount_paid.required' => __('validation.custom.amount_paid.required'),
            'amount_paid.numeric' => __('validation.custom.amount_paid.numeric'),
            'amount_paid.min' => __('validation.custom.amount_paid.min'),
            'payment_method.string' => __('validation.custom.payment_method.string'),
            'transaction_id.string' => __('validation.custom.transaction_id.string'),
            'meta_data.json' => __('validation.custom.meta_data.json'),
        ]);

        $subscription->update($request->all());

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy(UserSubscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }
}


