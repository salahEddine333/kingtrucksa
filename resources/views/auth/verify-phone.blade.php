@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-8 mt-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">{{ __('auth.verify_phone_number') }}</h2>

        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </div>
            <p class="text-gray-600">
                {{ __('auth.verification_code_sent') }}<br>
                <strong>{{ session('phone') }}</strong>
            </p>
        </div>

        <form method="POST" action="{{ route('verify.phone') }}">
            @csrf

            <div class="mb-6">
                <label for="otp" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.verification_code') }}</label>
                <input id="otp" type="text" name="otp" required maxlength="6" pattern="\d{6}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-center text-2xl tracking-widest @error('otp') border-red-500 @enderror"
                       placeholder="000000">
                @error('otp')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                {{ __('auth.verify_phone') }}
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600 mb-2">{{ __('auth.didnt_receive_code') }}</p>
            <form method="POST" action="{{ route('resend.otp') }}" class="inline">
                @csrf
                <button type="submit" class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                    {{ __('auth.resend_code') }}
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

{{--        @if(session('otp_code'))--}}
{{--            <div class="mt-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">--}}
{{--                <strong>{{ __('auth.demo_otp') }}:</strong> {{ session('otp_code') }}--}}
{{--            </div>--}}
{{--        @endif--}}
    </div>

    <script>
        // Restrict OTP input to numbers only
        document.getElementById('otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Auto-submit when 6 digits are entered
        document.getElementById('otp').addEventListener('input', function(e) {
            if (this.value.length === 6) {
                this.form.submit();
            }
        });
    </script>
@endsection
