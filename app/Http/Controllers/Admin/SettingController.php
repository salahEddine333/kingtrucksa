<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SettingTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::with('translations')
            ->ordered()
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function create()
    {
        $groups = Setting::distinct('group')->pluck('group');
        $types = ['text', 'textarea', 'number', 'boolean', 'select', 'file', 'email', 'url'];

        return view('admin.settings.create', compact('groups', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|unique:settings,key|max:255',
            'type' => 'required|in:text,textarea,number,boolean,select,file,email,url',
            'group' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'description' => 'nullable|string',
            'options' => 'nullable|array',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',

            // Translations
            'translations' => 'required|array',
            'translations.*.locale' => 'required|in:en,ar',
            'translations.*.label' => 'required|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.value' => 'nullable',
        ]);

        DB::beginTransaction();

        try {
            // Handle file upload for file type
            $value = $request->value;
            if ($request->type === 'file' && $request->hasFile('file')) {
                $file = $request->file('file');
                $path = $file->store('settings', 'public');
                $value = [$path];
            } elseif ($request->type === 'boolean') {
                $value = [$request->boolean('value')];
            } else {
                $value = [$request->value];
            }

            $setting = Setting::create([
                'key' => $request->key,
                'value' => $value,
                'type' => $request->type,
                'group' => $request->group,
                'label' => $request->label,
                'description' => $request->description,
                'options' => $request->options,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0,
            ]);

            // Create translations
            foreach ($request->translations as $translation) {
                $setting->translations()->create([
                    'locale' => $translation['locale'],
                    'label' => $translation['label'],
                    'description' => $translation['description'] ?? null,
                    'value' => isset($translation['value']) ? [$translation['value']] : null,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.settings.index')
                ->with('success', __('messages.setting_created_successfully'));

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => __('messages.failed_to_create_setting', ['error' => $e->getMessage()])]);
        }
    }

    public function show(Setting $setting)
    {
        $setting->load('translations');
        return view('admin.settings.show', compact('setting'));
    }

    public function edit(Setting $setting)
    {
        $setting->load('translations');
        $groups = Setting::distinct('group')->pluck('group');
        $types = ['text', 'textarea', 'number', 'boolean', 'select', 'file', 'email', 'url'];

        return view('admin.settings.edit', compact('setting', 'groups', 'types'));
    }

    public function update(Request $request, Setting $setting)
    {
        $request->validate([
            'key' => ['required', 'string', 'max:255', Rule::unique('settings')->ignore($setting->id)],
            'type' => 'required|in:text,textarea,number,boolean,select,file,email,url',
            'group' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'description' => 'nullable|string',
            'options' => 'nullable|array',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',

            // Translations
            'translations' => 'required|array',
            'translations.*.locale' => 'required|in:en,ar',
            'translations.*.label' => 'required|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.value' => 'nullable',
        ]);

        DB::beginTransaction();

        try {
            // Handle file upload for file type
            $value = $setting->value;
            if ($request->type === 'file' && $request->hasFile('file')) {
                // Delete old file if exists
                if ($setting->type === 'file' && !empty($setting->value[0])) {
                    Storage::disk('public')->delete($setting->value[0]);
                }

                $file = $request->file('file');
                $path = $file->store('settings', 'public');
                $value = [$path];
            } elseif ($request->type === 'boolean') {
                $value = [$request->boolean('value')];
            } elseif ($request->type !== 'file') {
                $value = [$request->value];
            }

            $setting->update([
                'key' => $request->key,
                'value' => $value,
                'type' => $request->type,
                'group' => $request->group,
                'label' => $request->label,
                'description' => $request->description,
                'options' => $request->options,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0,
            ]);

            // Update translations
            $setting->translations()->delete();
            foreach ($request->translations as $translation) {
                $setting->translations()->create([
                    'locale' => $translation['locale'],
                    'label' => $translation['label'],
                    'description' => $translation['description'] ?? null,
                    'value' => isset($translation['value']) ? [$translation['value']] : null,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.settings.index')
                ->with('success', __('messages.setting_updated_successfully'));

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => __('messages.failed_to_update_setting', ['error' => $e->getMessage()])]);
        }
    }

    public function destroy(Setting $setting)
    {
        try {
            // Delete associated file if exists
            if ($setting->type === 'file' && !empty($setting->value[0])) {
                Storage::disk('public')->delete($setting->value[0]);
            }

            $setting->delete();

            return redirect()->route('admin.settings.index')
                ->with('success', __('messages.setting_deleted_successfully'));

        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('messages.failed_to_delete_setting', ['error' => $e->getMessage()])]);
        }
    }

    public function toggleStatus(Setting $setting)
    {
        $setting->update(['is_active' => !$setting->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $setting->is_active,
            'message' => __('messages.setting_status_updated_successfully')
        ]);
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*.id' => 'required|exists:settings,id',
            'settings.*.sort_order' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            foreach ($request->settings as $settingData) {
                Setting::where('id', $settingData['id'])
                    ->update(['sort_order' => $settingData['sort_order']]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => __('messages.settings_order_updated_successfully')
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => __('messages.failed_to_update_settings_order', ['error' => $e->getMessage()])
            ], 500);
        }
    }
}
