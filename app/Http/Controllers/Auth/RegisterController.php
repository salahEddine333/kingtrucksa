<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use App\Models\TermsPolicy;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Services\TextMeBotService;

class RegisterController extends Controller
{
    protected $redirectTo = '/verify-phone';

    public function __construct()
    {
        $this->middleware('guest');
        $this->textBotService = new TextMeBotService();
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'regex:/^\d{10}$/', 'unique:users'],
            'version_number' => ['required', 'regex:/^\d{1,2}$/'],
            'user_type' => ['required', 'in:individual,company'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{9}$/', 'unique:users'],
            'password' => ['required', 'regex:/^\d{6}$/', 'confirmed'],
            'accept_terms_policy' => ['required', 'accepted'],
        ], [
            'password.regex' => 'Password must be exactly 6 digits.',
            'company_name.required_if' => 'Company name is required when user type is company.',
            'accept_terms_policy.accepted' => __('auth.must_accept_terms_policy'),
        ]);

        // If individual, use name as company_name, otherwise use provided company_name
        if ($validated['user_type'] === 'individual') {
            $validated['company_name'] = $validated['name'];
        }

        $validated['password'] = Hash::make($validated['password']);

        $activeTermsPolicy = TermsPolicy::getActive();
        if ($activeTermsPolicy) {
            $validated['accepted_terms_policy_version'] = $activeTermsPolicy->version;
            $validated['terms_policy_accepted_at'] = now();
        }

        $user = User::create($validated);

        // Create driver based on user type
        if ($user->user_type === 'individual') {
            $driver = new Driver([
                'name' => $user->name,
                'id_number' => $user->identity_number,
                'version_number' => $user->version_number,
                'driver_phone' => $user->phone,
                'document_number' => 0
            ]);

            $user->driver()->save($driver);
        }

        // Generate and send OTP
        $otpCode = $user->generateOtp();

        // For demo purposes, we'll store it in session
        session(['otp_user_id' => $user->id, 'otp_code' => $otpCode]);

        event(new Registered($user));

        $this->sendMessage($user->phone, $otpCode);

        return redirect()->route('verify.phone')->with('phone', $user->phone);
    }

    public function sendMessage($phone, $code)
    {
        try {
            $message = __('messages.your_verification_code') . ': ' . $code;
            $response = $this->textBotService->sendMessage($phone, $message);

            Log::info('OTP sent successfully', [
                'phone' => $phone,
            ]);

            return response()->json($response);
        } catch (\Exception $e) {
            Log::error('Failed to send OTP', [
                'phone' => $phone,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    public function showVerifyPhone()
    {
        if (!session('otp_user_id')) {
            return redirect()->route('register');
        }
        $otp = session('otp_code'); // removed after test
        return view('auth.verify-phone', compact('otp'));
    }

    public function verifyPhone(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'regex:/^\d{6}$/'],
        ], [
            'otp.required' => __('validation.custom.otp.required'),
            'otp.regex' => __('validation.custom.otp.regex'),
        ]);

        $userId = session('otp_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('register')->withErrors(['otp' => __('messages.invalid_session')]);
        }

        if ($user->verifyOtp($request->otp)) {
            session()->forget(['otp_user_id', 'otp_code']);
            Auth::login($user);

            $this->sendWelcomeMessage($user);

            return redirect()->route('vehicles.create')->with('success', __('auth.phone_verified_successfully'));
        }

        return back()->withErrors(['otp' => __('auth.invalid_or_expired_otp')]);
    }

    public function resendOtp()
    {
        $userId = session('otp_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('register');
        }

        $otpCode = $user->generateOtp();
        session(['otp_code' => $otpCode]);

        $this->sendMessage($user->phone, $otpCode);

        return back()->with('success', __('auth.otp_resent_successfully'));
    }

    public function sendWelcomeMessage($user)
    {
        try {
            $plan = $user->plan;
            $freeDocuments = $plan ? $plan->n_docs : 0;

            $message = __('messages.welcome_message', [
                'name' => $user->name,
                'free_documents' => $freeDocuments,
            ]);

            $this->textBotService->sendMessage($user->phone, $message);

            Log::info('Welcome message sent successfully', [
                'user_id' => $user->id,
                'phone' => $user->phone,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send welcome message', [
                'user_id' => $user->id,
                'phone' => $user->phone,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
