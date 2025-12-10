@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-8 py-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Website Settings</h1>
                    <p class="text-indigo-100">Manage your website configuration and content</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('admin.settings.create') }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 hover:scale-105 transition-all duration-200 shadow-lg">
                        <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add New Setting
                    </a>
                </div>
            </div>
        </div>

        <!-- Settings Groups -->
        <div class="p-8">
            @forelse($settings as $group => $groupSettings)
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 capitalize">{{ ucfirst($group) }} Settings</h2>
                        <span class="text-sm text-gray-500">{{ $groupSettings->count() }} settings</span>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($groupSettings as $setting)
                                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <h3 class="font-medium text-gray-900">{{ $setting->getLabel() }}</h3>
                                            <p class="text-sm text-gray-500 mt-1">{{ $setting->key }}</p>
                                            @if($setting->getDescription())
                                                <p class="text-xs text-gray-400 mt-1">{{ $setting->getDescription() }}</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                            <button onclick="toggleStatus({{ $setting->id }})"
                                                    class="toggle-btn {{ $setting->is_active ? 'bg-green-500' : 'bg-gray-300' }} relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                                <span class="sr-only">Toggle setting</span>
                                                <span class="{{ $setting->is_active ? 'translate-x-6' : 'translate-x-[-5px]' }} inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ ucfirst($setting->type) }}
                                        </span>
                                    </div>

                                    <div class="text-sm text-gray-600 mb-4">
                                        <strong>Current Value:</strong>
                                        @if($setting->type === 'boolean')
                                            <span class="ml-1 {{ $setting->getValue() ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $setting->getValue() ? 'Yes' : 'No' }}
                                            </span>
                                        @elseif($setting->type === 'file')
                                            @if($setting->getValue())
                                                <a href="{{ Storage::url($setting->getValue()) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                                    View File
                                                </a>
                                            @else
                                                <span class="text-gray-400">No file uploaded</span>
                                            @endif
                                        @else
                                            <span class="ml-1">{{ is_array($setting->getValue()) ? implode($setting->getValue()) : Str::limit($setting->getValue(), 50) }}</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                        <a href="{{ route('admin.settings.edit', $setting) }}"
                                           class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                            Edit
                                        </a>
                                        <a href="{{ route('admin.settings.show', $setting) }}"
                                           class="text-green-600 hover:text-green-800 font-medium text-sm">
                                            View
                                        </a>
                                        <form action="{{ route('admin.settings.destroy', $setting) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Are you sure you want to delete this setting?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Settings Found</h3>
                    <p class="text-gray-500 mb-4">Start by creating your first website setting</p>
                    <a href="{{ route('admin.settings.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                        Create First Setting
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
function toggleStatus(settingId) {
    fetch(`/admin/settings/${settingId}/toggle-status`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to update setting status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating setting status');
    });
}
</script>
@endsection
