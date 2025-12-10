@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('good_types.good_types') }}</h1>
                <p class="mt-2 text-sm text-gray-600">{{ __('good_types.manage_good_types') }}</p>
            </div>
            <a href="{{ route('admin.good-types.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                {{ __('good_types.create_new_good_type') }}
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        @if($parentTypes->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('good_types.bayan_id') }}</th>
                            {{--<th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('good_types.parent_type') }}</th>--}}
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('good_types.name_en') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('good_types.name_ar') }}</th>
                            {{--                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('good_types.children') }}</th>--}}
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('good_types.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($parentTypes as $type)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $type->bayan_id ?? 'N/A' }}</td>
                                {{--<td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">Parent</td>--}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $type->name_en ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $type->name_ar ?? 'N/A' }}</td>
                                {{--                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $type->children()->count() }}</td>--}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2 rtl:space-x-reverse">
                                    <a href="{{ route('admin.good-types.edit', $type) }}" class="text-blue-600 hover:text-blue-900">{{ __('good_types.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.good-types.destroy', $type) }}" class="inline" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('{{ __('good_types.delete_confirmation_message') }}')">
                                            {{ __('good_types.delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @if($type->children()->count() > 0)
                                @foreach($type->children as $child)
                                    <tr class="hover:bg-gray-50 bg-gray-25">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $child->bayan_id ?? 'N/A' }}</td>
                                        {{--<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Child</td>--}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $child->name_en ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $child->name_ar ?? 'N/A' }}</td>
                                        {{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">0</td>--}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2 rtl:space-x-reverse">
                                            <a href="{{ route('admin.good-types.edit', $child) }}" class="text-blue-600 hover:text-blue-900">{{ __('good_types.edit') }}</a>
                                            <form method="POST" action="{{ route('admin.good-types.destroy', $child) }}" class="inline" onsubmit="return confirm('{{ __('good_types.delete_confirmation_message') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('{{ __('good_types.delete_confirmation_message') }}')">
                                                    {{ __('good_types.delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    {{ __('good_types.no_good_types_found') }}
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $parentTypes->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-600">{{ __('good_types.no_good_types_found') }}</p>
            </div>
        @endif
    </div>
@endsection
