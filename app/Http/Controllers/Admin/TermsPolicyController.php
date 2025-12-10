<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TermsPolicy;
use Illuminate\Http\Request;

class TermsPolicyController extends Controller
{
    public function index()
    {
        $termsPolicies = TermsPolicy::ordered()->paginate(15);
        return view('admin.terms-policies.index', compact('termsPolicies'));
    }

    public function create()
    {
        return view('admin.terms-policies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:10',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active'] ?? false) {
            TermsPolicy::where('is_active', true)->update(['is_active' => false]);
        }

        TermsPolicy::create([
            'version' => TermsPolicy::getLatestVersion() + 1,
            'content' => $validated['content'],
            'is_active' => $validated['is_active'] ?? false,
            'effective_date' => now()->toDateString(),
        ]);

        return redirect()->route('admin.terms-policies.index')
            ->with('success', __('messages.terms_policy_created_successfully'));
    }

    public function show(TermsPolicy $termsPolicy)
    {
        return view('admin.terms-policies.show', compact('termsPolicy'));
    }

    public function edit(TermsPolicy $termsPolicy)
    {
        return view('admin.terms-policies.edit', compact('termsPolicy'));
    }

    public function update(Request $request, TermsPolicy $termsPolicy)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:10',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active'] ?? false) {
            TermsPolicy::where('is_active', true)->where('id', '!=', $termsPolicy->id)->update(['is_active' => false]);
        }

        $termsPolicy->update([
            'content' => $validated['content'],
            'is_active' => $validated['is_active'] ?? $termsPolicy->is_active,
        ]);

        return redirect()->route('admin.terms-policies.index')
            ->with('success', __('messages.terms_policy_updated_successfully'));
    }

    public function destroy(TermsPolicy $termsPolicy)
    {
        if ($termsPolicy->is_active) {
            return back()->withErrors(['error' => __('messages.cannot_delete_active_terms_policy')]);
        }

        $termsPolicy->delete();

        return redirect()->route('admin.terms-policies.index')
            ->with('success', __('messages.terms_policy_deleted_successfully'));
    }

    public function toggleStatus(TermsPolicy $termsPolicy)
    {
        if (!$termsPolicy->is_active) {
            TermsPolicy::where('is_active', true)->update(['is_active' => false]);
            $termsPolicy->update(['is_active' => true]);
        }

        return response()->json([
            'success' => true,
            'is_active' => $termsPolicy->is_active,
            'message' => __('messages.terms_policy_status_updated_successfully')
        ]);
    }
}
