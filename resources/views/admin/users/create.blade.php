@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-2 max-w-4xl mx-auto mt-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.create_new_user') }}</h1>
            <p class="text-gray-600">{{ __('admin.add_user_to_system') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="mb-4">
                    <label for="user_type" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.user_type') }}</label>
                    <select id="user_type" name="user_type" required onchange="toggleCompanyField()"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_type') border-red-500 @enderror">
                        <option value="">{{ __('auth.select_user_type') }}</option>
                        <option value="individual" {{ old('user_type') == 'individual' ? 'selected' : '' }}>{{ __('auth.individual') }}</option>
                        <option value="company" {{ old('user_type') == 'company' ? 'selected' : '' }}>{{ __('auth.company') }}</option>
                    </select>
                    @error('user_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.full_name') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="company_name_field" style="display: none;">
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.company_name') }}</label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('company_name') border-red-500 @enderror">
                        @error('company_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-4 mb-4 space-x-2 rtl:space-x-reverse mt-6">
                    <div class="col-span-3">
                        <label for="identity_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.identity_number') }}</label>
                        <input type="text" id="identity_number" name="identity_number" value="{{ old('identity_number') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('identity_number') border-red-500 @enderror">
                        @error('identity_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-1">
                        <label for="version_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.version') }}</label>
                        <input type="text" id="version_number" name="version_number" value="{{ old('version_number') }}" required maxlength="2"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('version_number') border-red-500 @enderror">
                        @error('version_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.phone_number') }}</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="plan_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.plan') }}</label>
                        <select id="plan_id" name="plan_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('plan_id') border-red-500 @enderror">
                            <option value="">{{ __('common.select') }} {{ __('admin.plan') }}</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }} - {{ $plan->is_free ? __('subscription_plans.free') : '$' . $plan->price }}
                                    ({{ $plan->n_docs == -1 ? __('common.unlimited') : $plan->n_docs }} {{ __('transport.transport_documents') }})
                                </option>
                            @endforeach
                        </select>
                        @error('plan_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.password_6_digits') }}</label>
                        <input type="password" id="password" name="password" required maxlength="6" pattern="\d{6}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                        @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-4 rtl:space-x-reverse">
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        {{ __('common.cancel') }}
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        {{ __('common.create') }} {{ __('admin.user') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleCompanyField() {
            const userType = document.getElementById('user_type').value;
            const companyField = document.getElementById('company_name_field');
            const companyInput = document.getElementById('company_name');

            if (userType === 'company') {
                companyField.style.display = 'block';
                companyInput.required = true;
            } else {
                companyField.style.display = 'none';
                companyInput.required = false;
                companyInput.value = '';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleCompanyField();
        });

        // Restrict password inputs to numbers only
        document.getElementById('password').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Restrict identity and version numbers to digits only
        document.getElementById('identity_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('version_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
@endsection
