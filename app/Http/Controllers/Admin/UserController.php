<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $users = User::with(['plan', 'profile'])->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['plan', 'profile']);
        return view('admin.users.show', compact('user'));
    }

    public function create()
    {
        $plans = Plan::all();
        return view('admin.users.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'identity_number' => 'required|string|regex:/^\d+$/|unique:users',
            'version_number' => 'required|regex:/^\d{2}$/',
            'user_type' => 'required|in:individual,company',
            'company_name' => 'required_if:user_type,company|string|max:255',
            'phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/|unique:users',
            'password' => 'required|regex:/^\d{6}$/',
            'plan_id' => 'required|exists:plans,id',
        ], [
            'password.regex' => 'Password must be exactly 6 digits.',
            'company_name.required_if' => 'Company name is required when user type is company.',
        ]);

        $userData = $request->all();

        // If individual, use name as company_name
        if ($userData['user_type'] === 'individual') {
            $userData['company_name'] = $userData['name'];
        }

        $userData['password'] = Hash::make($userData['password']);
        $userData['phone_verified_at'] = now(); // Admin created users are auto-verified

        User::create($userData);

        return redirect()->route('admin.users.index')->with('success', __('messages.user_created_successfully'));
    }

    public function edit(User $user)
    {
        $plans = Plan::all();
        return view('admin.users.edit', compact('user', 'plans'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'identity_number' => 'required|string|regex:/^\d+$/|unique:users,identity_number,' . $user->id,
            'version_number' => 'required|regex:/^\d{2}$/',
            'user_type' => 'required|in:individual,company',
            'company_name' => 'required_if:user_type,company|string|max:255',
            'phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/|unique:users,phone,' . $user->id,
            'plan_id' => 'required|exists:plans,id',
        ], [
            'company_name.required_if' => 'Company name is required when user type is company.',
        ]);

        $userData = $request->only(['name', 'identity_number', 'version_number', 'user_type', 'company_name', 'phone', 'plan_id']);

        // If individual, use name as company_name
        if ($userData['user_type'] === 'individual') {
            $userData['company_name'] = $userData['name'];
        }

        DB::beginTransaction();
        try {
            // Check if plan is being changed
            $planChanged = $user->plan_id != $userData['plan_id'];

            if ($planChanged) {
                $newPlan = Plan::findOrFail($userData['plan_id']);

                // Create transaction for admin-initiated plan change
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'plan_id' => $newPlan->id,
                    'payment_method_id' => null,
                    'order_id' => 'ADMIN-' . time() . '-' . $user->id,
                    'amount' => 0,
                    'fee_amount' => 0,
                    'tax_amount' => 0,
                    'total_amount' => 0,
                    'currency' => 'SAR',
                    'status' => Transaction::STATUS_COMPLETED,
                    'payment_status' => Transaction::PAYMENT_STATUS_CAPTURED,
                    'billing_cycle' => 'monthly',
                    'paid_at' => now(),
                    'billing_details' => [
                        'name' => $user->name,
                        'phone' => $user->phone,
                        'user_type' => $user->user_type,
                        'company_name' => $user->company_name,
                    ],
                    'meta_data' => [
                        'admin_initiated' => true,
                        'admin_id' => auth()->guard('admin')->id(),
                        'previous_plan_id' => $user->plan_id,
                        'changed_at' => now(),
                    ],
                ]);

                // Cancel all existing active subscriptions
                UserSubscription::where('user_id', $user->id)
                    ->where('status', 'active')
                    ->update([
                        'status' => 'cancelled',
                        'end_date' => now(),
                    ]);

                // Calculate subscription end date
                $endDate = $this->calculateEndDate($newPlan->validity_days ?? 30);

                // Create new active subscription
                UserSubscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $newPlan->id,
                    'status' => 'active',
                    'start_date' => now(),
                    'end_date' => $endDate,
                    'billing_cycle' => 'monthly',
                    'amount_paid' => 0,
                    'payment_method' => 'admin',
                    'transaction_id' => $transaction->id,
                    'documents_used' => 0,
                    'documents_remaining' => $newPlan->n_docs ?? 0,
                    'features_data' => $newPlan->features ?? null,
                    'meta_data' => [
                        'activated_by_admin' => true,
                        'admin_id' => auth()->guard('admin')->id(),
                        'activated_at' => now(),
                        'transaction_reference' => $transaction->id,
                    ],
                ]);
            }

            // Update user data
            $user->update($userData);

            DB::commit();
            return redirect()->route('admin.users.index')->with('success', __('messages.user_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', __('messages.failed_to_update_user', ['error' => $e->getMessage()]));
        }
    }

    protected function calculateEndDate($validityDays = null)
    {
        if ($validityDays && $validityDays > 0) {
            return now()->addDays(intval($validityDays));
        }
        return now()->addMonth();
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', __('messages.user_deleted_successfully'));
    }
}
