<?php

namespace App\Http\Controllers;

use App\Models\ItemUnit;
use App\Models\Waybill;
use App\Models\Trip;
use App\Models\City;
use App\Models\GoodType;
use App\Models\DocPaymentMethod;
use App\Models\CancelStatus;
use App\Services\BayanApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WaybillController extends Controller
{
    protected $bayanApiService;

    public function __construct(BayanApiService $bayanApiService)
    {
        $this->bayanApiService = $bayanApiService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Waybill::with(['trip', 'senderCity', 'recipientCity', 'paymentMethod'])
            ->whereHas('trip', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('trip_id')) {
            $query->where('trip_id', $request->trip_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('sender_name', 'like', '%' . $search . '%')
                    ->orWhere('recipient_name', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('bayan_id')) {
            $query->where('bayan_waybill_id', 'like', '%' . $request->bayan_id . '%');
        }

        $waybills = $query->latest()->paginate(15);

        // Statistics
        $totalWaybills = Waybill::whereHas('trip', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();

        $activeWaybills = Waybill::whereHas('trip', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'active')->count();

        $pendingWaybills = Waybill::whereHas('trip', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'pending')->count();

        $completedWaybills = Waybill::whereHas('trip', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'completed')->count();

        // Get trips for filter
        $trips = Trip::where('user_id', $user->id)->get();

        return view('waybills.index', compact(
            'waybills',
            'totalWaybills',
            'activeWaybills',
            'pendingWaybills',
            'completedWaybills',
            'trips'
        ));
    }

    public function create(Request $request)
    {
        $user = Auth::user();

        $trips = Trip::where('user_id', $user->id)
            ->where('status', 'active')
            ->get();

        $cities = City::all();
        $goodTypes = GoodType::all();
        $paymentMethods = DocPaymentMethod::all();
        $unites = ItemUnit::all();

        $selectedTrip = null;
        if ($request->filled('trip_id')) {
            $selectedTrip = Trip::where('user_id', $user->id)
                ->where('id', $request->trip_id)
                ->first();
        }

        return view('waybills.create', compact(
            'trips',
            'cities',
            'goodTypes',
            'paymentMethods',
            'selectedTrip',
            'unites'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:20',
            'sender_city_id' => 'required|exists:cities,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'recipient_city_id' => 'required|exists:cities,id',
            'fare' => 'required|numeric|min:0',
            'payment_method_id' => 'required|exists:doc_payment_methods,id',
            'unite' => 'required|exists:item_units,id',
            'good_type_id' => 'required|exists:good_types,id',
        ], [
            'trip_id.required' => __('validation.custom.trip_id.required'),
            'trip_id.exists' => __('validation.custom.trip_id.exists'),
            'sender_name.required' => __('validation.custom.sender_name.required'),
            'sender_name.string' => __('validation.custom.sender_name.string'),
            'sender_name.max' => __('validation.custom.sender_name.max'),
            'sender_phone.required' => __('validation.custom.sender_phone.required'),
            'sender_phone.string' => __('validation.custom.sender_phone.string'),
            'sender_phone.max' => __('validation.custom.sender_phone.max'),
            'sender_city_id.required' => __('validation.custom.sender_city_id.required'),
            'sender_city_id.exists' => __('validation.custom.sender_city_id.exists'),
            'recipient_name.required' => __('validation.custom.recipient_name.required'),
            'recipient_name.string' => __('validation.custom.recipient_name.string'),
            'recipient_name.max' => __('validation.custom.recipient_name.max'),
            'recipient_phone.required' => __('validation.custom.recipient_phone.required'),
            'recipient_phone.string' => __('validation.custom.recipient_phone.string'),
            'recipient_phone.max' => __('validation.custom.recipient_phone.max'),
            'recipient_city_id.required' => __('validation.custom.recipient_city_id.required'),
            'recipient_city_id.exists' => __('validation.custom.recipient_city_id.exists'),
            'fare.required' => __('validation.custom.fare.required'),
            'fare.numeric' => __('validation.custom.fare.numeric'),
            'fare.min' => __('validation.custom.fare.min'),
            'payment_method_id.required' => __('validation.custom.payment_method_id.required'),
            'payment_method_id.exists' => __('validation.custom.payment_method_id.exists'),
            'unite.required' => __('validation.custom.unite.required'),
            'unite.exists' => __('validation.custom.unite.exists'),
            'good_type_id.required' => __('validation.custom.good_type_id.required'),
            'good_type_id.exists' => __('validation.custom.good_type_id.exists'),
        ]);

        DB::beginTransaction();

        try {
            $user = Auth::user();

            // Verify trip belongs to user
            $trip = Trip::where('id', $request->trip_id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Separate waybill data from item data (following TripController pattern)
            $waybillOnlyData = [
                'trip_id' => $request->trip_id,
                'sender_name' => $request->sender_name,
                'sender_phone' => $request->sender_phone,
                'sender_country_code' => City::findOrfail($request->sender_city_id)->region->code,
                'sender_city_id' => $request->sender_city_id,
                'sender_address' => $request->sender_address ?? '',
                'sender_notes' => $request->sender_notes ?? null,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'recipient_country_code' => City::findOrfail($request->recipient_city_id)->region->code,
                'recipient_city_id' => $request->recipient_city_id,
                'recipient_address' => $request->recipient_address ?? '',
                'recipient_notes' => $request->recipient_notes ?? null,
                'deliver_to_client' => $request->deliver_to_client ?? true,
                'fare' => $request->fare,
                'tradable' => $request->tradable ?? false,
                'extra_charges' => $request->extra_charges ?? null,
                'payment_method_id' => $request->payment_method_id,
                'payment_comment' => $request->payment_comment ?? null,
                'paid_by_sender' => $request->paid_by_sender ?? false,
                'receiving_country_code' => City::findOrfail($request->sender_city_id)->region->code,
                'receiving_city_id' => $request->sender_city_id,
                'receiving_address' => $request->sender_address ?? '',
                'delivery_country_code' => City::findOrfail($request->recipient_city_id)->region->code,
                'delivery_city_id' => $request->recipient_city_id,
                'delivery_address' => $request->recipient_address ?? '',
            ];

            // Create the waybill
            $waybill = Waybill::create($waybillOnlyData);

            // Create waybill items if they exist (following TripController pattern)
            if (isset($request->quantity) && $request->quantity) {
                $itemData = [
                    'unit_id' => $request->unite ?? 1,
                    'valid' => $request->valid ?? true,
                    'quantity' => $request->quantity,
                    'price' => $request->price ?? null,
                    'good_type_id' => $request->good_type_id,
                    'weight' => $request->weight ?? 0,
                    'dimensions' => $request->dimensions ?? '',
                    'dangerous_code' => $request->dangerous_code ?? null,
                    'item_number' => $request->item_number ?? '',
                ];

                $waybill->items()->create($itemData);
            }

            // Only sync with Bayan API if trip has bayan_trip_id
            if ($trip->bayan_trip_id) {
                // Prepare data for Bayan API
                $bayanWaybillData = $this->prepareBayanWaybillData($request, $trip);

                Log::info('Prepared Bayan Waybill Data', $bayanWaybillData);

                // Send to Bayan API
                $bayanResponse = $this->bayanApiService->addWaybill($bayanWaybillData);

                Log::info('Bayan API Waybill Response', $bayanResponse);

                // Update waybill with Bayan waybill ID
                $waybill->update([
                    'bayan_waybill_id' => $bayanResponse['waybillId'],
                    'status' => 'active'
                ]);
            }

            DB::commit();

            $message = $trip->bayan_trip_id ? __('messages.waybill_created_synced') : __('messages.waybill_created_successfully');
            return redirect()->route('waybills.show', $waybill)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Waybill creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withInput()
                ->with('error', __('messages.failed_to_create_waybill', ['error' => $e->getMessage()]));
        }
    }

    public function show(Waybill $waybill)
    {
        $this->authorize('view', $waybill);

        $waybill->load([
            'trip.driver',
            'trip.vehicle',
            'senderCity',
            'recipientCity',
            'receivingCity',
            'deliveryCity',
            'items.goodType',
            'paymentMethod'
        ]);

        // Get cancel reasons for modal
        $cancelReasons = CancelStatus::all();

        return view('waybills.show', compact('waybill', 'cancelReasons'));
    }

    public function edit(Waybill $waybill)
    {
        $this->authorize('update', $waybill);

        if ($waybill->status !== 'active') {
            return back()->with('error', __('messages.only_active_waybills_editable'));
        }

        $user = Auth::user();

        $waybill->load(['senderCity', 'recipientCity', 'items']);

        $trips = Trip::where('user_id', $user->id)
            ->where('status', 'active')
            ->get();

        $cities = City::all();
        $goodTypes = GoodType::all();
        $paymentMethods = DocPaymentMethod::all();
        $unites = ItemUnit::all();

        return view('waybills.edit', compact(
            'waybill',
            'trips',
            'cities',
            'goodTypes',
            'paymentMethods',
            'unites'
        ));
    }

    public function update(Request $request, Waybill $waybill)
    {
        $this->authorize('update', $waybill);

        if ($waybill->status !== 'active') {
            return back()->with('error', __('messages.only_active_waybills_updatable'));
        }

        $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:20',
            'sender_city_id' => 'required|exists:cities,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'recipient_city_id' => 'required|exists:cities,id',
            'fare' => 'required|numeric|min:0',
            'payment_method_id' => 'required|exists:doc_payment_methods,id',
            'unite' => 'required|exists:item_units,id',
            'good_type_id' => 'required|exists:good_types,id',
        ], [
            'sender_name.required' => __('validation.custom.sender_name.required'),
            'sender_name.string' => __('validation.custom.sender_name.string'),
            'sender_name.max' => __('validation.custom.sender_name.max'),
            'sender_phone.required' => __('validation.custom.sender_phone.required'),
            'sender_phone.string' => __('validation.custom.sender_phone.string'),
            'sender_phone.max' => __('validation.custom.sender_phone.max'),
            'sender_city_id.required' => __('validation.custom.sender_city_id.required'),
            'sender_city_id.exists' => __('validation.custom.sender_city_id.exists'),
            'recipient_name.required' => __('validation.custom.recipient_name.required'),
            'recipient_name.string' => __('validation.custom.recipient_name.string'),
            'recipient_name.max' => __('validation.custom.recipient_name.max'),
            'recipient_phone.required' => __('validation.custom.recipient_phone.required'),
            'recipient_phone.string' => __('validation.custom.recipient_phone.string'),
            'recipient_phone.max' => __('validation.custom.recipient_phone.max'),
            'recipient_city_id.required' => __('validation.custom.recipient_city_id.required'),
            'recipient_city_id.exists' => __('validation.custom.recipient_city_id.exists'),
            'fare.required' => __('validation.custom.fare.required'),
            'fare.numeric' => __('validation.custom.fare.numeric'),
            'fare.min' => __('validation.custom.fare.min'),
            'payment_method_id.required' => __('validation.custom.payment_method_id.required'),
            'payment_method_id.exists' => __('validation.custom.payment_method_id.exists'),
            'unite.required' => __('validation.custom.unite.required'),
            'unite.exists' => __('validation.custom.unite.exists'),
            'good_type_id.required' => __('validation.custom.good_type_id.required'),
            'good_type_id.exists' => __('validation.custom.good_type_id.exists'),
        ]);

        DB::beginTransaction();

        try {
            // Separate waybill data from item data (following TripController pattern)
            $waybillOnlyData = [
                'sender_name' => $request->sender_name,
                'sender_phone' => $request->sender_phone,
                'sender_country_code' => City::findOrfail($request->sender_city_id)->region->code,
                'sender_city_id' => $request->sender_city_id,
                'sender_address' => $request->sender_address ?? '',
                'sender_notes' => $request->sender_notes ?? null,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'recipient_country_code' => City::findOrfail($request->recipient_city_id)->region->code,
                'recipient_city_id' => $request->recipient_city_id,
                'recipient_address' => $request->recipient_address ?? '',
                'recipient_notes' => $request->recipient_notes ?? null,
                'deliver_to_client' => $request->deliver_to_client ?? true,
                'fare' => $request->fare,
                'tradable' => $request->tradable ?? false,
                'extra_charges' => $request->extra_charges ?? null,
                'payment_method_id' => $request->payment_method_id,
                'payment_comment' => $request->payment_comment ?? null,
                'paid_by_sender' => $request->paid_by_sender ?? false,
                'receiving_country_code' => City::findOrfail($request->sender_city_id)->region->code,
                'receiving_city_id' => $request->sender_city_id,
                'receiving_address' => $request->sender_address ?? '',
                'delivery_country_code' => City::findOrfail($request->recipient_city_id)->region->code,
                'delivery_city_id' => $request->recipient_city_id,
                'delivery_address' => $request->recipient_address ?? '',
            ];

            // Update local waybill record
            $waybill->update($waybillOnlyData);

            // Update or create waybill items if they exist (following TripController pattern)
            if (isset($request->quantity) && $request->quantity) {
                $itemData = [
                    'unit_id' => $request->unite ?? 1,
                    'valid' => $request->valid ?? true,
                    'quantity' => $request->quantity,
                    'price' => $request->price ?? null,
                    'good_type_id' => $request->good_type_id,
                    'weight' => $request->weight ?? 0,
                    'dimensions' => $request->dimensions ?? '',
                    'dangerous_code' => $request->dangerous_code ?? null,
                    'item_number' => $request->item_number ?? '',
                ];

                // Update or create the first item
                $existingItem = $waybill->items()->first();
                if ($existingItem) {
                    $existingItem->update($itemData);
                } else {
                    $waybill->items()->create($itemData);
                }
            }

            // Sync with Bayan API if waybill has bayan_waybill_id
            if ($waybill->bayan_waybill_id) {
                // Prepare data for Bayan API
                $bayanWaybillData = $this->prepareBayanUpdateData($request, $waybill);

                Log::info('Prepared Bayan Waybill Update Data', $bayanWaybillData);

                // Send to Bayan API
                $bayanResponse = $this->bayanApiService->updateWaybill($bayanWaybillData);

                Log::info('Bayan API Waybill Update Response', $bayanResponse ?? ['success' => true]);
            }

            DB::commit();

            $message = $waybill->bayan_waybill_id ? __('messages.waybill_updated_synced') : __('messages.waybill_updated_successfully');
            return redirect()->route('waybills.show', $waybill)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Waybill update failed', [
                'waybill_id' => $waybill->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withInput()
                ->with('error', __('messages.failed_to_update_waybill', ['error' => $e->getMessage()]));
        }
    }

    public function close(Request $request, Waybill $waybill)
    {
        $this->authorize('update', $waybill);

        if ($waybill->status !== 'active') {
            return response()->json(['success' => false, 'message' => __('messages.only_active_waybills_closable')]);
        }

        $request->validate([
            'actual_delivery_date' => 'required|date'
        ]);

        DB::beginTransaction();

        try {
            // Update local waybill
            $waybill->update([
                'status' => 'delivered',
                'actual_delivery_date' => $request->actual_delivery_date
            ]);

            // Sync with Bayan API if waybill has bayan_waybill_id
            if ($waybill->bayan_waybill_id) {
                $this->bayanApiService->closeWaybill(
                    $waybill->bayan_waybill_id,
                    $request->actual_delivery_date
                );
            }

            DB::commit();

            session()->flash('success', __('messages.waybill_closed_successfully'));

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Waybill close failed', [
                'waybill_id' => $waybill->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => __('messages.failed_to_close_waybill', ['error' => $e->getMessage()])]);
        }
    }

    public function cancel(Request $request, Waybill $waybill)
    {
        $this->authorize('update', $waybill);

        if ($waybill->status !== 'active') {
            return response()->json(['success' => false, 'message' => __('messages.only_active_waybills_cancelable')]);
        }

        $request->validate([
            'reason_id' => 'required|integer|min:1|max:4|exists:cancel_statuses,id'
        ]);

        DB::beginTransaction();

        try {
            // Update local waybill
            $waybill->update([
                'status' => 'cancelled',
                'cancel_status_id' => $request->reason_id
            ]);

            // Sync with Bayan API if waybill has bayan_waybill_id
            if ($waybill->bayan_waybill_id) {
                $this->bayanApiService->cancelWaybill(
                    $waybill->bayan_waybill_id,
                    $request->reason_id
                );
            }

            DB::commit();
            session()->flash('success', __('messages.waybill_canceled_successfully'));
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Waybill cancel failed', [
                'waybill_id' => $waybill->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => __('messages.failed_to_cancel_waybill', ['error' => $e->getMessage()])]);
        }
    }

    private function prepareBayanWaybillData($request, $trip)
    {
        return [
            'tripId' => (int)$trip->bayan_trip_id,
            'sender' => [
                'name' => $request->sender_name,
                'phone' => $request->sender_phone,
                'countryCode' => 'SA',
                'cityId' => (int)$request->sender_city_id,
                'address' => $request->sender_address ?? '',
                'notes.txt' => $request->sender_notes ?? ''
            ],
            'recipient' => [
                'name' => $request->recipient_name,
                'phone' => $request->recipient_phone,
                'countryCode' => 'SA',
                'cityId' => (int)$request->recipient_city_id,
                'address' => $request->recipient_address ?? '',
                'notes.txt' => $request->recipient_notes ?? ''
            ],
            'items' => [
                [
                    'unitId' => intval($request->unite ?? 1),
                    'valid' => isset($request->valid) ? (bool)$request->valid : true,
                    'quantity' => floatval($request->quantity ?? 1),
                    'price' => $request->price ? (float)$request->price : null,
                    'goodTypeId' => $request->good_type_id ? (int)$request->good_type_id : null,
                    'weight' => floatval($request->weight ?? 0),
                    'dimensions' => $request->dimensions ?? '',
                    'dangerousCode' => intval($request->dangerous_code ?? 0),
                    'itemNumber' => $request->item_number ?? ''
                ]
            ],
            'deliverToClient' => isset($request->deliver_to_client) ? (bool)$request->deliver_to_client : true,
            'fare' => (float)$request->fare,
            'tradable' => isset($request->tradable) ? (bool)$request->tradable : false,
            'extraCharges' => $request->extra_charges ?? '',
            'paymentMethodId' => (int)$request->payment_method_id,
            'paymentComment' => $request->payment_comment ?? '',
            'paidBySender' => isset($request->paid_by_sender) ? (bool)$request->paid_by_sender : false,
            'receivingLocation' => [
                'countryCode' => 'SA',
                'cityId' => (int)$request->sender_city_id,
                'address' => $request->sender_address ?? ''
            ],
            'deliveryLocation' => [
                'countryCode' => 'SA',
                'cityId' => (int)$request->recipient_city_id,
                'address' => $request->recipient_address ?? ''
            ]
        ];
    }

    private function prepareBayanUpdateData($request, $waybill)
    {
        return [
            'waybillId' => (int)$waybill->bayan_waybill_id,
            'sender' => [
                'name' => $request->sender_name,
                'phone' => $request->sender_phone,
                'countryCode' => 'SA',
                'cityId' => (int)$request->sender_city_id,
                'address' => $request->sender_address ?? '',
                'notes.txt' => $request->sender_notes ?? ''
            ],
            'recipient' => [
                'name' => $request->recipient_name,
                'phone' => $request->recipient_phone,
                'countryCode' => 'SA',
                'cityId' => (int)$request->recipient_city_id,
                'address' => $request->recipient_address ?? '',
                'notes.txt' => $request->recipient_notes ?? ''
            ],
            'items' => [
                [
                    'unitId' => intval($request->unite ?? 1),
                    'valid' => isset($request->valid) ? (bool)$request->valid : true,
                    'quantity' => floatval($request->quantity ?? 1),
                    'price' => $request->price ? (float)$request->price : null,
                    'goodTypeId' => $request->good_type_id ? (int)$request->good_type_id : null,
                    'weight' => floatval($request->weight ?? 0),
                    'dimensions' => $request->dimensions ?? '',
                    'dangerousCode' => intval($request->dangerous_code ?? 0),
                    'itemNumber' => $request->item_number ?? ''
                ]
            ],
            'deliverToClient' => isset($request->deliver_to_client) ? (bool)$request->deliver_to_client : true,
            'fare' => (float)$request->fare,
            'tradable' => isset($request->tradable) ? (bool)$request->tradable : false,
            'extraCharges' => $request->extra_charges ?? '',
            'paymentMethodId' => (int)$request->payment_method_id,
            'paymentComment' => $request->payment_comment ?? '',
            'paidBySender' => isset($request->paid_by_sender) ? (bool)$request->paid_by_sender : false,
            'receivingLocation' => [
                'countryCode' => 'SA',
                'cityId' => (int)$request->sender_city_id,
                'address' => $request->sender_address ?? ''
            ],
            'deliveryLocation' => [
                'countryCode' => 'SA',
                'cityId' => (int)$request->recipient_city_id,
                'address' => $request->recipient_address ?? ''
            ]
        ];
    }
}
