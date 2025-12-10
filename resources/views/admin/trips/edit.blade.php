@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <a href="{{ route('admin.trips.show', $trip) }}" class="text-blue-600 hover:text-blue-900">← {{ __('common.back') }}</a>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Trip #{{ $trip->id }}</h1>

            <form method="POST" action="{{ route('admin.trips.update', $trip) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Status</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ $trip->status === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Expected Delivery Date</label>
                        <input type="date" name="expected_delivery_date" value="{{ $trip->expected_delivery_date?->format('Y-m-d') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('expected_delivery_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Actual Delivery Date</label>
                        <input type="date" name="actual_delivery_date" value="{{ $trip->actual_delivery_date?->format('Y-m-d') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('actual_delivery_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $trip->notes }}</textarea>
                    @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        {{ __('common.save') }}
                    </button>
                    <a href="{{ route('admin.trips.show', $trip) }}" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-medium">
                        {{ __('common.cancel') }}
                    </a>
                </div>
            </form>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Trip Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">User/Company</p>
                        <p class="font-medium text-gray-900">{{ $trip->user?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Driver</p>
                        <p class="font-medium text-gray-900">{{ $trip->driver?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Vehicle</p>
                        <p class="font-medium text-gray-900">{{ $trip->vehicle?->getFullPlateNumberAttribute() ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Received Date</p>
                        <p class="font-medium text-gray-900">{{ $trip->received_date?->format('Y-m-d H:i') ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Additional Details</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Bayan Trip ID</p>
                        <p class="font-medium text-gray-900">{{ $trip->bayan_trip_id ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Related Waybills</p>
                        <p class="font-medium text-gray-900">{{ $trip->waybills()->count() }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Created</p>
                        <p class="font-medium text-gray-900">{{ $trip->created_at?->format('Y-m-d H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Last Updated</p>
                        <p class="font-medium text-gray-900">{{ $trip->updated_at?->format('Y-m-d H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
