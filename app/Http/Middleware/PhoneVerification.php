<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PhoneVerification
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if(!$user) {
            return redirect()->route('login');
        }
        if(!$user->hasVerifiedPhone()) {
            // Generate and send OTP
            $otpCode = $user->generateOtp();
            // Here you would send the OTP via SMS
            session(['otp_user_id' => $user->id, 'otp_code' => $otpCode]);
            return redirect()->route('verify.phone')->with('phone', $user->phone);
        }
        return $next($request);
    }
}
