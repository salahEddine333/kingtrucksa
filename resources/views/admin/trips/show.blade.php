@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <a href="{{ route('admin.trips.index') }}" class="text-blue-600 hover:text-blue-900">← {{ __('common.back') }}</a>
        </div>

        <div class="grid grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Trip ID</h3>
                <p class="mt-2 text-3xl font-bold text-gray-900">#{{ $trip->id }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Status</h3>
                <p class="mt-2 text-lg font-semibold {{ $trip->status === 'delivered' ? 'text-green-600' : ($trip->status === 'pending' ? 'text-yellow-600' : 'text-blue-600') }}">
                    {{ ucfirst($trip->status) }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Waybills</h3>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $trip->waybills()->count() }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Trip Details</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">User/Company</p>
                        <p class="font-medium text-gray-900">{{ $trip->user?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Driver</p>
                        <p class="font-medium text-gray-900">{{ $trip->driver?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Extra Driver</p>
                        <p class="font-medium text-gray-900">{{ $trip->extraDriver?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Vehicle</p>
                        <p class="font-medium text-gray-900">{{ $trip->vehicle?->getFullPlateNumberAttribute() ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Dates & Timeline</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Received Date</p>
                        <p class="font-medium text-gray-900">{{ $trip->received_date?->format('Y-m-d H:i') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Expected Delivery</p>
                        <p class="font-medium text-gray-900">{{ $trip->expected_delivery_date?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Actual Delivery</p>
                        <p class="font-medium text-gray-900">{{ $trip->actual_delivery_date?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Bayan Trip ID</p>
                        <p class="font-medium text-gray-900">{{ $trip->bayan_trip_id ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($trip->notes)
            <div class="mt-6 bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Notes</h2>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $trip->notes }}</p>
            </div>
        @endif

        @if($trip->waybills()->count() > 0)
            <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Related Waybills</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waybill ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @foreach($trip->waybills as $waybill)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $waybill->id }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        @if($waybill->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($waybill->status === 'completed') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($waybill->status ?? 'N/A') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $waybill->items()->count() }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $waybill->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="mt-6 flex gap-4">
            <a href="{{ route('admin.trips.edit', $trip) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                {{ __('common.edit') }}
            </a>
            <form method="POST" action="{{ route('admin.trips.destroy', $trip) }}" class="inline" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    {{ __('common.delete') }}
                </button>
            </form>
        </div>
    </div>
@endsection
