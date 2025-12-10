<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\PaymentMethodTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentMethodController extends Controller
{
    public function index(Request $request)
    {
        $query = PaymentMethod::with(['translation', 'translations']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('code', 'like', '%' . $request->search . '%')
                    ->orWhereHas('translations', function($subQ) use ($request) {
                        $subQ->where('name', 'like', '%' . $request->search . '%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $paymentMethods = $query->orderBy('sort_order')->paginate(15);

        return view('admin.payment-methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        $supportedCurrencies = config('payment_gateways.supported_currencies', ['SAR', 'USD', 'EUR']);
        return view('admin.payment-methods.create', compact('supportedCurrencies'));
    }

    public function store(Request $request)
    {
        $this->validatePaymentMethod($request);

        DB::beginTransaction();
        try {
            $paymentMethod = PaymentMethod::create([
                'code' => Str::slug($request->code),
                'name' => $request->name,
                'description' => $request->description,
                'icon' => $this->handleIconUpload($request),
                'fee_percentage' => $request->fee_percentage ?? 0,
                'fee_fixed' => $request->fee_fixed ?? 0,
                'supported_currencies' => $request->supported_currencies ?? [],
                'configuration' => $request->configuration ?? [],
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0,
            ]);

            // Create translations
            $this->createTranslations($paymentMethod, $request);

            DB::commit();
            return redirect()->route('admin.payment-methods.index')
                ->with('success', __('messages.payment_method_created_successfully'));
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', __('messages.failed_to_create_payment_method', ['error' => $e->getMessage()]))
                ->withInput();
        }
    }

    public function show(PaymentMethod $paymentMethod)
    {
        $paymentMethod->load(['translations', 'translation']);
        return view('admin.payment-methods.show', compact('paymentMethod'));
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        $paymentMethod->load('translations');
        $supportedCurrencies = config('payment_gateways.supported_currencies', ['SAR', 'USD', 'EUR']);
        return view('admin.payment-methods.edit', compact('paymentMethod', 'supportedCurrencies'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $this->validatePaymentMethod($request, $paymentMethod->id);

        DB::beginTransaction();
        try {
            $updateData = [
                'code' => Str::slug($request->code),
                'name' => $request->name,
                'description' => $request->description,
                'fee_percentage' => $request->fee_percentage ?? 0,
                'fee_fixed' => $request->fee_fixed ?? 0,
                'supported_currencies' => $request->supported_currencies ?? [],
                'configuration' => $request->configuration ?? [],
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0,
            ];

            // Handle icon upload
            if ($request->hasFile('icon')) {
                // Delete old icon
                if ($paymentMethod->icon) {
                    Storage::disk('public')->delete($paymentMethod->icon);
                }
                $updateData['icon'] = $this->handleIconUpload($request);
            }

            $paymentMethod->update($updateData);

            // Update translations
            $this->updateTranslations($paymentMethod, $request);

            DB::commit();
            return redirect()->route('admin.payment-methods.index')
                ->with('success', __('messages.payment_method_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', __('messages.failed_to_update_payment_method', ['error' => $e->getMessage()]))
                ->withInput();
        }
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        try {
            // Check if payment method is being used
            if ($paymentMethod->transactions()->exists()) {
                return back()->with('error', __('messages.cannot_delete_payment_method_with_transactions'));
            }

            // Delete icon file
            if ($paymentMethod->icon) {
                Storage::disk('public')->delete($paymentMethod->icon);
            }

            $paymentMethod->delete();

            return redirect()->route('admin.payment-methods.index')
                ->with('success', __('messages.payment_method_deleted_successfully'));
        } catch (\Exception $e) {
            return back()->with('error', __('messages.failed_to_delete_payment_method', ['error' => $e->getMessage()]));
        }
    }

    public function toggleStatus(PaymentMethod $paymentMethod)
    {
        $paymentMethod->update(['is_active' => !$paymentMethod->is_active]);

        $message = $paymentMethod->is_active ? __('messages.payment_method_activated_successfully') : __('messages.payment_method_deactivated_successfully');
        return back()->with('success', $message);
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:payment_methods,id',
            'items.*.sort_order' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->items as $item) {
                PaymentMethod::where('id', $item['id'])
                    ->update(['sort_order' => $item['sort_order']]);
            }

            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    protected function validatePaymentMethod(Request $request, $id = null)
    {
        $rules = [
            'code' => 'required|string|max:50|unique:payment_methods,code' . ($id ? ",$id" : ''),
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'fee_percentage' => 'nullable|numeric|min:0|max:100',
            'fee_fixed' => 'nullable|numeric|min:0',
            'supported_currencies' => 'nullable|array',
            'supported_currencies.*' => 'string|in:' . implode(',', config('payment_gateways.supported_currencies', [])),
            'configuration' => 'nullable|array',
            'configuration.use_iframe' => 'nullable|boolean',
            'configuration.enable_credit_card' => 'nullable|boolean',
            'configuration.enable_apple_pay' => 'nullable|boolean',
            'configuration.enable_stc_pay' => 'nullable|boolean',
            'configuration.publishable_key' => 'nullable|string|max:500',
            'configuration.secret_key' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',

            // Translations
            'translations' => 'nullable|array',
            'translations.*.locale' => 'required|string|size:2',
            'translations.*.name' => 'required|string|max:255',
            'translations.*.description' => 'nullable|string|max:1000',
            'translations.*.instructions' => 'nullable|string|max:2000',
        ];

        return $request->validate($rules);
    }

    protected function handleIconUpload(Request $request): ?string
    {
        if (!$request->hasFile('icon')) {
            return null;
        }

        $file = $request->file('icon');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        return $file->storeAs('payment-methods', $filename, 'public');
    }

    protected function createTranslations(PaymentMethod $paymentMethod, Request $request): void
    {
        if (!$request->has('translations')) {
            return;
        }

        foreach ($request->translations as $translation) {
            if (empty($translation['locale']) || empty($translation['name'])) {
                continue;
            }

            PaymentMethodTranslation::create([
                'payment_method_id' => $paymentMethod->id,
                'locale' => $translation['locale'],
                'name' => $translation['name'],
                'description' => $translation['description'] ?? null,
                'instructions' => $translation['instructions'] ?? null,
            ]);
        }
    }

    protected function updateTranslations(PaymentMethod $paymentMethod, Request $request): void
    {
        if (!$request->has('translations')) {
            return;
        }

        // Delete existing translations
        $paymentMethod->translations()->delete();

        // Create new translations
        $this->createTranslations($paymentMethod, $request);
    }
}
