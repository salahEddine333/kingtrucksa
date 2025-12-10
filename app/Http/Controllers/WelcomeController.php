<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\TermsPolicy;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Get website settings
        $settings = [
            'contact' => Setting::getByGroup('contact'),
            'company' => Setting::getByGroup('company'),
            'social' => Setting::getByGroup('social'),
            'hero' => Setting::getByGroup('hero'),
            'features' => Setting::getByGroup('features'),
        ];

        return view('welcome', compact('settings'));
    }

    public function contact()
    {
        $contactSettings = Setting::getByGroup('contact');

        return response()->json([
            'success' => true,
            'data' => [
                'email' => $contactSettings['contact_email'] ?? 'info@example.com',
                'phone' => $contactSettings['contact_phone'] ?? '+966 50 123 4567',
                'address' => $contactSettings['contact_address'] ?? 'Riyadh, Saudi Arabia',
                'working_hours' => $contactSettings['working_hours'] ?? 'Sun - Thu: 9:00 AM - 6:00 PM',
                'whatsapp' => $contactSettings['whatsapp_number'] ?? '+966 50 123 4567',
            ]
        ]);
    }

    public function privacy()
    {
        $privacySettings = Setting::getByGroup('privacy');

        return response()->json([
            'success' => true,
            'data' => [
                'policy' => $privacySettings['privacy_policy'] ?? 'Our privacy policy content...',
                'terms' => $privacySettings['terms_of_service'] ?? 'Our terms of service...',
                'last_updated' => $privacySettings['policy_last_updated'] ?? now()->format('Y-m-d'),
            ]
        ]);
    }

    public function termsPolicy()
    {
        $termsPolicy = TermsPolicy::getActive();

        if (!$termsPolicy) {
            abort(404, __('messages.terms_policy_not_found'));
        }

        return view('terms-policy', compact('termsPolicy'));
    }

    public function getTermsPolicy()
    {
        $termsPolicy = TermsPolicy::getActive();

        if (!$termsPolicy) {
            return response()->json([
                'success' => false,
                'message' => __('messages.terms_policy_not_found')
            ]);
        }

        return response()->json([
            'success' => true,
            'termsPolicy' => [
                'version' => $termsPolicy->version,
                'content' => $termsPolicy->content,
                'effective_date' => $termsPolicy->effective_date->toDateString(),
                'updated_at' => $termsPolicy->updated_at->format('Y-m-d H:i'),
            ]
        ]);
    }
}
