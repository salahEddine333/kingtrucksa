<?php

namespace App\Http\Controllers;

use App\Services\DocumentUsageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    protected $documentUsageService;

    public function __construct(DocumentUsageService $documentUsageService)
    {
        $this->middleware('auth');
        $this->documentUsageService = $documentUsageService;
    }

    public function show()
    {
        $user = Auth::user();
        $documentUsage = $this->documentUsageService->getUserDocumentUsage($user);
        return view('profile.show', compact('user', 'documentUsage'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'identity_number' => [
                'required',
                'string',
                'regex:/^\d+$/',
                Rule::unique('users')->ignore($user->id),
            ],
            'version_number' => [
                'required',
                'regex:/^\d{1,2}$/',
            ],
            'bio' => 'nullable|string|max:1000',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => __('validation.custom.name.required'),
            'name.string' => __('validation.custom.name.string'),
            'name.max' => __('validation.custom.name.max'),
            'phone.string' => __('validation.custom.phone.string'),
            'phone.max' => __('validation.custom.phone.max'),
            'identity_number.required' => __('validation.custom.identity_number.required'),
            'identity_number.string' => __('validation.custom.identity_number.string'),
            'identity_number.regex' => __('validation.custom.identity_number.regex'),
            'identity_number.unique' => __('validation.custom.identity_number.unique'),
            'version_number.required' => __('validation.custom.version_number.required'),
            'version_number.regex' => __('validation.custom.version_number.regex'),
            'bio.string' => __('validation.custom.bio.string'),
            'bio.max' => __('validation.custom.bio.max'),
            'date_of_birth.date' => __('validation.custom.date_of_birth.date'),
            'address.string' => __('validation.custom.address.string'),
            'address.max' => __('validation.custom.address.max'),
            'city.string' => __('validation.custom.city.string'),
            'city.max' => __('validation.custom.city.max'),
            'country.string' => __('validation.custom.country.string'),
            'country.max' => __('validation.custom.country.max'),
            'avatar.image' => __('validation.custom.avatar.image'),
            'avatar.mimes' => __('validation.custom.avatar.mimes'),
            'avatar.max' => __('validation.custom.avatar.max'),
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'identity_number' => $request->identity_number,
            'version_number' => $request->version_number,
        ]);

        $profileData = [
            'bio' => $request->bio,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'city' => $request->city,
            'country' => $request->country,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->profile->avatar) {
                Storage::delete('public/' . $user->profile->avatar);
            }
            $profileData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->profile->update($profileData);

        if($user->user_type === 'individual') {
            $user->driver()->update([
                'name' => $user->name,
                'id_number' => $user->identity_number,
                'version_number' => $user->version_number,
                'driver_phone' => $user->phone,
            ]);
        }

        return redirect()->route('profile.show')->with('success', __('messages.profile_updated_successfully'));
    }
}
