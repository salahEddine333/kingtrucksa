@extends('layouts.app')

@section('content')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center my-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('trips.create.title') }}
                </h2>
                <a href="{{ route('trips.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('trips.create.back_to_trips') }}
                </a>
            </div>
            <!-- Status Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">حالة البوليصة</h3>
                            @php
                                $statusClasses = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'completed' => 'bg-blue-100 text-blue-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusClasses[$waybill->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $waybill->status_label }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">تاريخ الإنشاء</p>
                            <p class="text-lg font-medium">{{ $waybill->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>

                    @if($waybill->status === 'active')
                        <div class="mt-4 flex space-x-2 rtl:space-x-reverse">
                            <button onclick="showCloseModal({{ $waybill->id }})"
                                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                                <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                إغلاق البوليصة
                            </button>
                            <button onclick="showCancelModal({{ $waybill->id }})"
                                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                                <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                إلغاء البوليصة
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Trip Information -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                <div class="bg-indigo-50 px-6 py-4 border-b border-indigo-200">
                    <h3 class="text-lg font-medium text-indigo-900">معلومات الرحلة</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500">رقم الرحلة</p>
                            <p class="text-lg text-gray-900">
                                <a href="{{ route('trips.show', $waybill->trip) }}" class="text-indigo-600 hover:text-indigo-900">
                                    #{{ $waybill->trip->bayan_trip_id ?? $waybill->trip->id }}
                                </a>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">السائق</p>
                            <p class="text-lg text-gray-900">{{ $waybill->trip->driver->name ?? 'غير محدد' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">المركبة</p>
                            <p class="text-lg text-gray-900">{{ $waybill->trip->vehicle->plate_number ?? 'غير محدد' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Waybill Details -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Sender Information -->
                <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                    <div class="bg-green-50 px-6 py-4 border-b border-green-200">
                        <h3 class="text-lg font-medium text-green-900">معلومات المرسل</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">الاسم</p>
                            <p class="text-lg text-gray-900">{{ $waybill->sender_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">الهاتف</p>
                            <p class="text-lg text-gray-900">{{ $waybill->sender_phone }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">المدينة</p>
                            <p class="text-lg text-gray-900">{{ $waybill->senderCity->name_ar ?? 'غير محدد' }}</p>
                        </div>
                        @if($waybill->sender_address)
                            <div>
                                <p class="text-sm font-medium text-gray-500">العنوان</p>
                                <p class="text-lg text-gray-900">{{ $waybill->sender_address }}</p>
                            </div>
                        @endif
                        @if($waybill->sender_notes)
                            <div>
                                <p class="text-sm font-medium text-gray-500">ملاحظات</p>
                                <p class="text-lg text-gray-900">{{ $waybill->sender_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recipient Information -->
                <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                    <div class="bg-blue-50 px-6 py-4 border-b border-blue-200">
                        <h3 class="text-lg font-medium text-blue-900">معلومات المستلم</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">الاسم</p>
                            <p class="text-lg text-gray-900">{{ $waybill->recipient_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">الهاتف</p>
                            <p class="text-lg text-gray-900">{{ $waybill->recipient_phone }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">المدينة</p>
                            <p class="text-lg text-gray-900">{{ $waybill->recipientCity->name_ar ?? 'غير محدد' }}</p>
                        </div>
                        @if($waybill->recipient_address)
                            <div>
                                <p class="text-sm font-medium text-gray-500">العنوان</p>
                                <p class="text-lg text-gray-900">{{ $waybill->recipient_address }}</p>
                            </div>
                        @endif
                        @if($waybill->recipient_notes)
                            <div>
                                <p class="text-sm font-medium text-gray-500">ملاحظات</p>
                                <p class="text-lg text-gray-900">{{ $waybill->recipient_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @forelse($waybill->items as $index => $item)
                <!-- Item Details -->
                <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                    <div class="bg-purple-50 px-6 py-4 border-b border-purple-200">
                        <h3 class="text-lg font-medium text-purple-900">تفاصيل الشحنة ({{ $index + 1 }})</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <p class="text-sm font-medium text-gray-500">الكمية</p>
                                <p class="text-lg text-gray-900">{{ $item->quantity }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">الوزن</p>
                                <p class="text-lg text-gray-900">{{ $item->weight }} {{ $item->unit->name_arabic }} </p>
                            </div>
                            @if($item->price)
                                <div>
                                    <p class="text-sm font-medium text-gray-500">قيمة البضاعة</p>
                                    <p class="text-lg text-gray-900">{{ number_format($item->price, 2) }} ريال</p>
                                </div>
                            @endif
                            @if($item->goodType)
                                <div>
                                    <p class="text-sm font-medium text-gray-500">نوع البضاعة</p>
                                    <p class="text-lg text-gray-900">{{ $item->goodType->name_arabic }}</p>
                                </div>
                            @endif
                        </div>

                        @if($waybill->dimensions || $waybill->item_number || $waybill->dangerous_code)
                            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                                @if($waybill->dimensions)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">الأبعاد</p>
                                        <p class="text-lg text-gray-900">{{ $waybill->dimensions }}</p>
                                    </div>
                                @endif
                                @if($waybill->item_number)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">رقم القطعة</p>
                                        <p class="text-lg text-gray-900">{{ $waybill->item_number }}</p>
                                    </div>
                                @endif
                                @if($waybill->dangerous_code)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">كود المواد الخطرة</p>
                                        <p class="text-lg text-gray-900">{{ $waybill->dangerous_code }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <!-- Item Details -->
                <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                    <div class="bg-purple-50 px-6 py-4 border-b border-purple-200">
                        <h3 class="text-lg font-medium text-purple-900">تفاصيل الشحنة</h3>
                    </div>
                    <div class="p-6">
                        No datas
                    </div>
                </div>
            @endforelse

            <!-- Payment Information -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                <div class="bg-yellow-50 px-6 py-4 border-b border-yellow-200">
                    <h3 class="text-lg font-medium text-yellow-900">معلومات الدفع</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500">قيمة الشحن</p>
                            <p class="text-lg text-gray-900">{{ number_format($waybill->fare, 2) }} ريال</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">طريقة الدفع</p>
                            <p class="text-lg text-gray-900">{{ $waybill->paymentMethod->name_arabic ?? 'غير محدد' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">مدفوع من</p>
                            <p class="text-lg text-gray-900">
                                @if($waybill->paid_by_sender)
                                    <span class="text-green-600">المرسل</span>
                                @else
                                    <span class="text-orange-600">المستلم</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($waybill->extra_charges)
                            <div>
                                <p class="text-sm font-medium text-gray-500">رسوم إضافية</p>
                                <p class="text-lg text-gray-900">{{ $waybill->extra_charges }}</p>
                            </div>
                        @endif
                        @if($waybill->payment_comment)
                            <div>
                                <p class="text-sm font-medium text-gray-500">تعليق الدفع</p>
                                <p class="text-lg text-gray-900">{{ $waybill->payment_comment }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center space-x-4 space-x-reverse">
                            @if($waybill->tradable)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    قابل للتداول
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            @if($waybill->actual_delivery_date || $waybill->cancelReason)
                <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">معلومات إضافية</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($waybill->actual_delivery_date)
                                <div>
                                    <p class="text-sm font-medium text-gray-500">تاريخ التسليم الفعلي</p>
                                    <p class="text-lg text-gray-900">{{ $waybill->actual_delivery_date->format('Y-m-d') }}</p>
                                </div>
                            @endif
                            @if($waybill->cancelReason)
                                <div>
                                    <p class="text-sm font-medium text-gray-500">سبب الإلغاء</p>
                                    <p class="text-lg text-gray-900">{{ $waybill->cancelReason->name_arabic ?? 'غير محدد' }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Close Waybill Modal -->
    <div id="closeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">إغلاق البوليصة</h3>
                    <button onclick="hideCloseModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="closeForm">
                    <div class="mb-4">
                        <label for="actual_delivery_date" class="block text-sm font-medium text-gray-700 mb-2">
                            تاريخ التسليم الفعلي
                        </label>
                        <input type="date" id="actual_delivery_date" name="actual_delivery_date" required
                               value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                        <button type="button" onclick="hideCloseModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            إلغاء
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                            إغلاق البوليصة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cancel Waybill Modal -->
    <div id="cancelModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">إلغاء البوليصة</h3>
                    <button onclick="hideCancelModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="cancelForm">
                    <div class="mb-4">
                        <label for="cancel_reason" class="block text-sm font-medium text-gray-700 mb-2">
                            سبب الإلغاء
                        </label>
                        <select id="cancel_reason" name="reason_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            <option value="">اختر سبب الإلغاء</option>
                            @foreach($cancelReasons as $reason)
                                @php
                                    $name = app()->getLocale() === 'ar' ? $reason->name_ar : $reason->name_en;
                                @endphp
                                <option value="{{ $reason->id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                        <button type="button" onclick="hideCancelModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            إلغاء
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                            إلغاء البوليصة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentWaybillId = null;

        function showCloseModal(waybillId) {
            currentWaybillId = waybillId;
            document.getElementById('closeModal').classList.remove('hidden');
        }

        function hideCloseModal() {
            document.getElementById('closeModal').classList.add('hidden');
            currentWaybillId = null;
        }

        function showCancelModal(waybillId) {
            currentWaybillId = waybillId;
            document.getElementById('cancelModal').classList.remove('hidden');
        }

        function hideCancelModal() {
            document.getElementById('cancelModal').classList.add('hidden');
            currentWaybillId = null;
        }

        document.getElementById('closeForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const actualDeliveryDate = document.getElementById('actual_delivery_date').value;

            if (!actualDeliveryDate) {
                alert('يرجى إدخال تاريخ التسليم الفعلي');
                return;
            }

            const route = `{{ route('waybills.close', ':id') }}`.replace(':id', currentWaybillId);

            fetch(route, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    actual_delivery_date: actualDeliveryDate
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    hideCloseModal();
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء إغلاق البوليصة: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء إغلاق البوليصة');
            });
        });

        document.getElementById('cancelForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const reasonId = document.getElementById('cancel_reason').value;

            if (!reasonId) {
                alert('يرجى اختيار سبب الإلغاء');
                return;
            }

            const route = `{{ route('waybills.cancel', ':id') }}`.replace(':id', currentWaybillId);

            fetch(route, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    reason_id: parseInt(reasonId)
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        hideCancelModal();
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء إلغاء البوليصة: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ أثناء إلغاء البوليصة');
                });
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const closeModal = document.getElementById('closeModal');
            const cancelModal = document.getElementById('cancelModal');

            if (event.target === closeModal) {
                hideCloseModal();
            }

            if (event.target === cancelModal) {
                hideCancelModal();
            }
        }
    </script>
@endsection
