<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TextMeBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    protected $redirectTo = '/dashboard';
    protected $textBotService;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->textBotService = new TextMeBotService();
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => __('validation.custom.login.required'),
            'login.string' => __('validation.custom.login.string'),
            'password.required' => __('validation.custom.password.required'),
            'password.string' => __('validation.custom.password.string'),
        ]);

        $loginField = $request->input('login');
        $password = $request->input('password');

        // Determine if login field is phone or identity number
        $user = null;
        $loginType = null;

        if (preg_match('/^\+[1-9]\d{1,14}$/', $loginField)) {
            // It's a phone number
            $user = User::where('phone', $loginField)->first();
            $loginType = 'phone';
        } elseif (preg_match('/^\d+$/', $loginField)) {
            // It's an identity number
            $user = User::where('identity_number', $loginField)->first();
            $loginType = 'identity_number';
        }

        if (!$user) {
            // Provide field-specific error message
            if ($loginType === 'phone') {
                throw ValidationException::withMessages([
                    'login' => [__('auth.phone_not_found')],
                ]);
            } elseif ($loginType === 'identity_number') {
                throw ValidationException::withMessages([
                    'login' => [__('auth.identity_number_not_found')],
                ]);
            } else {
                throw ValidationException::withMessages([
                    'login' => [__('auth.credentials_do_not_match')],
                ]);
            }
        }

        // Verify password
        if (!Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => [__('auth.password_incorrect')],
            ]);
        }

        // Check if phone is verified
        if (!$user->hasVerifiedPhone()) {
            // Generate and send OTP
            $otpCode = $user->generateOtp();
            // Here you would send the OTP via SMS
            session(['otp_user_id' => $user->id, 'otp_code' => $otpCode]);
            return redirect()->route('verify.phone')->with('phone', $user->phone);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended($this->redirectTo);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function sendPasswordResetOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string'
        ], [
            'phone.required' => __('validation.custom.phone.required'),
            'phone.string' => __('validation.custom.phone.string'),
        ]);

        try {
            // Find user by phone number
            $user = User::where('phone', $request->phone)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => __('auth.phone_not_found')
                ]);
            }

            // Generate OTP for password reset
            $otpCode = $user->generatePasswordResetOtp();

            // Store in session for backup
            session([
                'password_reset_otp_user_id' => $user->id,
                'password_reset_otp_code' => $otpCode
            ]);

            // Send OTP via WhatsApp
            $this->sendPasswordResetOtpMessage($user->phone, $otpCode);

            Log::info('Password reset OTP sent successfully', [
                'user_id' => $user->id,
                'phone' => $user->phone,
            ]);

            return response()->json([
                'success' => true,
                'message' => __('auth.otp_sent_successfully')
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send password reset OTP', [
                'phone' => $request->phone,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => __('auth.error_sending_otp')
            ]);
        }
    }

    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
            'new_password' => 'required|string|size:6|regex:/^\d{6}$/',
            'new_password_confirmation' => 'required|string|same:new_password'
        ], [
            'phone.required' => __('validation.custom.phone.required'),
            'phone.string' => __('validation.custom.phone.string'),
            'otp.required' => __('validation.custom.otp.required'),
            'otp.string' => __('validation.custom.otp.string'),
            'otp.size' => __('validation.custom.otp.size'),
            'new_password.required' => __('validation.custom.new_password.required'),
            'new_password.string' => __('validation.custom.new_password.string'),
            'new_password.size' => __('validation.custom.new_password.size'),
            'new_password.regex' => __('validation.custom.new_password.regex'),
            'new_password_confirmation.required' => __('validation.custom.new_password_confirmation.required'),
            'new_password_confirmation.string' => __('validation.custom.new_password_confirmation.string'),
            'new_password_confirmation.same' => __('validation.custom.new_password_confirmation.same'),
        ]);

        try {
            // Find user by phone number
            $user = User::where('phone', $request->phone)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => __('auth.phone_not_found')
                ]);
            }

            // Verify OTP for password reset
            if (!$user->verifyPasswordResetOtp($request->otp)) {
                return response()->json([
                    'success' => false,
                    'message' => __('auth.invalid_or_expired_otp')
                ]);
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            // Clear password reset OTP data
            $user->clearPasswordResetOtp();

            // Clear session data
            session()->forget(['password_reset_otp_user_id', 'password_reset_otp_code']);

            Log::info('Password reset successful', [
                'user_id' => $user->id,
                'phone' => $user->phone
            ]);

            return response()->json([
                'success' => true,
                'message' => __('auth.password_reset_success')
            ]);

        } catch (\Exception $e) {
            Log::error('Password reset failed', [
                'phone' => $request->phone,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => __('auth.error_resetting_password')
            ]);
        }
    }

    public function sendPasswordResetOtpMessage($phone, $otpCode)
    {
        try {
            $message = __('messages.password_reset_otp_message', [
                'otp' => $otpCode,
            ]);

            $this->textBotService->sendMessage($phone, $message);

            Log::info('Password reset OTP message sent successfully', [
                'phone' => $phone,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send password reset OTP message', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
