<?php

namespace App\Http\Controllers;

use App\Models\DocPaymentMethod;
use App\Models\ItemUnit;
use App\Models\Trip;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\City;
use App\Models\GoodType;
use App\Rules\CityCountryCodeValidation;
use App\Services\BayanApiService;
use App\Services\DocumentUsageService;
use App\Services\TripErrorHandlerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TripController extends Controller
{
    protected $bayanApiService;
    protected $documentUsageService;
    protected $tripFileProcessorService;
    protected $errorHandlerService;

    private $defaultSenderName = 'شركة الخطوط الارضية للخدمات اللوجستية';
    private $defaultRecipientName = 'شركة الخطوط الارضية للخدمات اللوجستية';

    public function __construct(
        BayanApiService $bayanApiService,
        DocumentUsageService $documentUsageService,
        \App\Services\TripFileProcessorService $tripFileProcessorService,
        TripErrorHandlerService $errorHandlerService
    ) {
        $this->bayanApiService = $bayanApiService;
        $this->documentUsageService = $documentUsageService;
        $this->tripFileProcessorService = $tripFileProcessorService;
        $this->errorHandlerService = $errorHandlerService;
    }

    public function index()
    {
        $trips = Trip::with(['vehicle', 'driver', 'extraDriver'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->type === 'company') {
            $drivers = Driver::where('user_id', $user->id)->get();
            $vehicles = Vehicle::whereIn('driver_id', $drivers->pluck('id'))->get();
        } else {
            $drivers = Driver::where('user_id', $user->id)->get();
            $vehicles = Vehicle::whereIn('driver_id', $drivers->pluck('id'))->get();
        }

        $cities = City::all();
        $goodTypes = GoodType::all();
        $paymentMethods = DocPaymentMethod::all();
        $unites = ItemUnit::all();
        $defaultSenderName = $this->defaultSenderName;
        $defaultRecipientName = $this->defaultRecipientName;

        return view('trips.create', compact('vehicles', 'drivers', 'cities', 'goodTypes', 'paymentMethods', 'unites', 'defaultSenderName', 'defaultRecipientName'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $documentValidation = $this->documentUsageService->validateDocumentCreation($user);
        if (!$documentValidation['valid']) {
            return back()->with('error', $documentValidation['message']);
        }

        Log::info('Trip creation request received', [
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'received_date' => 'required|date',
            'expected_delivery_date' => 'required|date|after:received_date',
            'waybills' => ['required', 'array', 'min:1', new CityCountryCodeValidation()],
        ]);

        // Get all unique city IDs from waybills
        $cityIds = collect($request->waybills)
            ->flatMap(fn($waybill) => [
                $waybill['sender_city_id'],
                $waybill['recipient_city_id']
            ])
            ->unique()
            ->values()
            ->toArray();
        // Preload cities with their regions
        $cities = City::whereIn('id', $cityIds)
            ->get()
            ->keyBy('id');


        // Modify the waybills array directly in the request
        $request->merge([
            'waybills' => collect($request->waybills)
                ->map(function ($waybill) use ($cities) {
                    $init_sender_address = City::findOrFail($waybill['sender_city_id']);
                    if($init_sender_address) {
                        $sender_address =  $init_sender_address->{app()->getLocale().'_name'};
                    } else {
                        $sender_address = null;
                    }
                    $init_recipient_address = City::findOrFail($waybill['recipient_city_id']);
                    if($init_recipient_address) {
                        $recipient_address =  $init_recipient_address->{app()->getLocale().'_name'};
                    } else {
                        $recipient_address = null;
                    }
                    return array_merge($waybill, [
                        'sender_country_code' => $cities[$waybill['sender_city_id']]->country_code,
                        'recipient_country_code' => $cities[$waybill['recipient_city_id']]->country_code,
                        'receiving_country_code' => $cities[$waybill['sender_city_id']]->country_code,
                        'receiving_city_id' => $waybill['sender_city_id'],
                        'receiving_address' => $sender_address ?? null,
                        'delivery_country_code' => $cities[$waybill['recipient_city_id']]->country_code,
                        'delivery_city_id' => $waybill['recipient_city_id'],
                        'delivery_address' => $recipient_address ?? null,
                    ]);
                })
                ->toArray()
        ]);

        DB::beginTransaction();
        try {
            // Create local trip record
            $trip = Trip::create([
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $request->driver_id,
                'extra_driver_id' => $request->extra_driver_id ?? null,
                'received_date' => $request->received_date,
                'expected_delivery_date' => $request->expected_delivery_date,
                'notes' => $request->notes ?? null,
                'user_id' => Auth::id(),
            ]);

            Log::info('Local trip created', ['trip_id' => $trip->id]);

            // Prepare Bayan API data using the exact format from the guide
            $bayanData = $this->prepareBayanTripData($request);

            Log::info('Bayan API data prepared', [
                'trip_id' => $trip->id,
                'bayan_data' => $bayanData
            ]);

            // Send to Bayan API
            $bayanResponse = $this->bayanApiService->createTrip($bayanData);

            Log::info('Bayan API response received', [
                'trip_id' => $trip->id,
                'bayan_response' => $bayanResponse
            ]);

            // Update trip with Bayan trip ID
            if (isset($bayanResponse['tripId'])) {
                $trip->update(['bayan_trip_id' => $bayanResponse['tripId']]);
            }

            if (!is_null($request->waybills)) {
                // Create waybills
                foreach ($request->waybills as $index => $waybillData) {
                    $init_sender_address = City::findOrFail($waybillData['sender_city_id']);
                    if($init_sender_address) {
                        $sender_address =  $init_sender_address->{app()->getLocale().'_name'};
                    } else {
                        $sender_address = null;
                    }
                    $init_recipient_address = City::findOrFail($waybillData['recipient_city_id']);
                    if($init_recipient_address) {
                        $recipient_address =  $init_recipient_address->{app()->getLocale().'_name'};
                    } else {
                        $recipient_address = null;
                    }
                    // Separate waybill data from item data
                    $waybillOnlyData = [
                        'sender_name' => $waybillData['sender_name'] ?? $this->defaultSenderName,
                        'sender_phone' => '+966537122999',
                        'sender_country_code' => City::findOrfail($waybillData['sender_city_id'])->country_code,
                        'sender_city_id' => $waybillData['sender_city_id'],
                        'sender_address' => $sender_address,
                        'sender_notes' => $waybillData['sender_notes'] ?? null,
                        'recipient_name' => $waybillData['recipient_name'] ?? $this->defaultRecipientName,
                        'recipient_phone' => '+966537122999',
                        'recipient_country_code' => City::findOrfail($waybillData['recipient_city_id'])->country_code,
                        'recipient_city_id' => $waybillData['recipient_city_id'],
                        'recipient_address' => $recipient_address,
                        'recipient_notes' => $waybillData['recipient_notes'] ?? null,
                        'deliver_to_client' => true,
                        'fare' => 500,
                        'tradable' => false,
                        'extra_charges' => $waybillData['extra_charges'] ?? null,
                        'payment_method_id' => 1,
                        'payment_comment' => $waybillData['payment_comment'] ?? null,
                        'paid_by_sender' => false,
                        'receiving_country_code' => City::findOrfail($waybillData['recipient_city_id'])->country_code,
                        'receiving_city_id' => $waybillData['receiving_city_id'],
                        'receiving_address' => $waybillData['receiving_address'],
                        'delivery_country_code' => City::findOrfail($waybillData['recipient_city_id'])->country_code,
                        'delivery_city_id' => $waybillData['delivery_city_id'],
                        'delivery_address' => $waybillData['delivery_address'],
                        'status' => 'active',
                    ];

                    // Create the waybill
                    $waybill = $trip->waybills()->create($waybillOnlyData);

                    // Create waybill items if they exist
                    if (isset($waybillData['quantity']) && $waybillData['quantity']) {
                        $itemData = [
                            'unit_id' => $waybillData['unite'] ?? 1,
                            'valid' => $waybillData['valid'] ?? true,
                            'quantity' => $waybillData['quantity'],
                            'price' => 1500,
                            'good_type_id' => $waybillData['good_type_id'],//\App\Models\GoodType::findOrFail($waybillData['good_type_id'])->bayan_id,
                            'weight' => $waybillData['weight'] ?? 0,
                            'dimensions' => $waybillData['dimensions'] ?? '',
                            'dangerous_code' => $waybillData['dangerous_code'] ?? null,
                            'item_number' => '',
                        ];

                        $waybill->items()->create($itemData);
                    }

                    // Update waybill with Bayan waybill ID
                    if (isset($bayanResponse['waybills'][$index]['waybillId'])) {
                        $waybill->update([
                            'bayan_waybill_id' => $bayanResponse['waybills'][$index]['waybillId']
                        ]);
                    }

                }
            }

            // Consume a document from user's quota
            $this->documentUsageService->consumeDocument($user);

            DB::commit();

            Log::info('Trip creation completed successfully', ['trip_id' => $trip->id]);

            $usage = $this->documentUsageService->getUserDocumentUsage($user);
            $message = __('messages.trip_created_successfully');
            if (isset($usage['warning'])) {
                $message .= ' ' . $usage['warning'];
            }


            try {
                $textMeBotService = new \App\Services\TextMeBotService();
                $phoneNumber = $user->phone;

                if (!$phoneNumber) {
                    Log::error(__('messages.user_phone_not_configured'));
                    goto ignorewhatsapp;
                }

                Log::info('Retrieving PDF for WhatsApp send', [
                    'trip_id' => $trip->id,
                    'bayan_trip_id' => $trip->bayan_trip_id
                ]);

                try {
                    $pdfContent = $this->bayanApiService->getTripPdf($trip->bayan_trip_id);
                } catch (\Exception $pdfException) {
                    Log::error('Failed to retrieve PDF from Bayan API', [
                        'trip_id' => $trip->id,
                        'bayan_trip_id' => $trip->bayan_trip_id,
                        'error' => $pdfException->getMessage()
                    ]);
                    goto ignorewhatsapp;
                }

                if (empty($pdfContent)) {
                    Log::error('PDF content is empty');
                    goto ignorewhatsapp;
                }

                $fileName = 'trip_' . $trip->bayan_trip_id . '.pdf';

                $documentUrl = $this->saveAndGetPublicDocumentUrl($pdfContent, $fileName);

                Log::info('Document URL generated for WhatsApp', [
                    'trip_id' => $trip->id,
                    'document_url' => $documentUrl
                ]);

                $messageWhats = __('messages.whatsapp_document_message', [
                    'bayan_trip_id' => $trip->bayan_trip_id
                ]);

                $message .= ', ' . $messageWhats;

                Log::info('Sending document to WhatsApp', [
                    'trip_id' => $trip->id,
                    'recipient' => $phoneNumber,
                    'document_url' => $documentUrl
                ]);

                $whatsappResponse = $textMeBotService->sendDocumentWithMessage(
                    $phoneNumber,
                    $documentUrl,
                    $messageWhats,
                    $fileName
                );

                Log::info('Trip document sent via WhatsApp successfully', [
                    'trip_id' => $trip->id,
                    'recipient' => $phoneNumber
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send trip document via WhatsApp', [
                    'trip_id' => $trip->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
            ignorewhatsapp:
            return redirect()->route('trips.show', $trip)
                ->with('success', $message)
                ->with('document_usage', $usage);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Trip creation failed', [
                'trip_id' => $trip->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $errorDetails = $this->errorHandlerService->getDetailedErrorResponse(
                $e->getMessage(),
                $bayanData ?? []
            );

            return back()->withErrors(['error' => $errorDetails['message']]);
        }
    }

    private function prepareBayanTripData(Request $request)
    {
        $vehicle = Vehicle::with('driver', 'plateType')->find($request->vehicle_id);
        $driver = Driver::find($request->driver_id);
        $extraDriver = !is_null($request->extra_driver_id) ? Driver::find($request->extra_driver_id) : null;
        // Using the exact structure from the guide with static information where needed
        $data = [
            'vehicle' => [
                'plateTypeId' => $vehicle->plate_type_id ?? 2, // Static value from guide
                'vehiclePlate' => [
                    'rightLetter' => $vehicle->plate_right_letter ?? 'أ',
                    'middleLetter' => $vehicle->plate_middle_letter ?? 'ر',
                    'leftLetter' => $vehicle->plate_left_letter ?? 'ه',
                    'number' => $vehicle->plate_number ?? '8365'
                ]
            ],
            'driver' => [
                'identityNumber' => $driver->id_number ?? '2242703805',
                'issueNumber' => intval($driver->version_number ?? 13),
                'mobile' => $driver->driver_phone ?? '+966556573410'
            ],
            'carrier' => [
                'type' => auth()->user()->user_type === 'company' ? 'COMPANY' : 'COMPANY', // Static from guide
                'moi' => '7017432951' // Static from guide
            ],
            'receivedDate' => Carbon::parse($request->received_date)->format('Y-m-d'),
            'expectedDeliveryDate' => Carbon::parse($request->expected_delivery_date)->format('Y-m-d'),
            'waybills' => []
        ];
        if(!is_null($extraDriver)) {
            $data['extraDriver'] = [
                'identityNumber' => $extraDriver->id_number ?? '2242703805',
                'issueNumber' => intval($extraDriver->version_number ?? 13),
                'mobile' => $extraDriver->driver_phone ?? '+966556573410'
            ];
        }

        if (!is_null($request->waybills)) {
            // Add waybills using the exact structure from the guide
            foreach ($request->waybills as $waybillData) {
                $waybillItems = [];

                // Build items array for this waybill - matching guide structure exactly
                if (isset($waybillData['quantity']) && $waybillData['quantity']) {
                    $waybillItems[] = [
                        'unitId' => intval($waybillData['unite'] ?? 7), // Default from guide
                        'valid' => isset($waybillData['valid']) ? (bool)$waybillData['valid'] : true,
                        'quantity' => floatval($waybillData['quantity'] ?? 4.0),
                        'price' => 1500,
                        'goodTypeId' => \App\Models\GoodType::findOrFail($waybillData['good_type_id'])->bayan_id, // Default from guide
                        'weight' => floatval($waybillData['weight'] ?? 4.0),
                        'dimensions' => $waybillData['dimensions'] ?? '20x 60',
                        'dangerousCode' => intval($waybillData['dangerous_code'] ?? 123),
                        'itemNumber' => null
                    ];
                }

                $init_sender_address = City::findOrFail($waybillData['sender_city_id']);
                if($init_sender_address) {
                    $sender_address =  $init_sender_address->{app()->getLocale().'_name'};
                } else {
                    $sender_address = null;
                }

                $init_recipient_address = City::findOrFail($waybillData['recipient_city_id']);
                if($init_recipient_address) {
                    $recipient_address =  $init_recipient_address->{app()->getLocale().'_name'};
                } else {
                    $recipient_address = null;
                }
                // Using exact structure from guide
                $data['waybills'][] = [
                    'sender' => [
                        'name' => $waybillData['sender_name'] ?? $this->defaultSenderName,
                        'phone' => '+966537122999',
                        'countryCode' => $waybillData['sender_country_code'] ?? 'SA',
                        'cityId' => \App\Models\City::findOrFail($waybillData['sender_city_id'])->bayan_id,
                        'address' => $sender_address ?? 'الرياض',
                        'notes' => $waybillData['sender_notes'] ?? null
                    ],
                    'recipient' => [
                        'name' => $waybillData['recipient_name'] ?? $this->defaultRecipientName,
                        'phone' => '+966537122999',
                        'countryCode' => $waybillData['recipient_country_code'] ?? 'SA',
                        'cityId' => \App\Models\City::findOrFail($waybillData['recipient_city_id'])->bayan_id,
                        'address' => $recipient_address ?? 'الرياض',
                        'notes' => $waybillData['recipient_notes'] ?? null
                    ],
                    'items' => $waybillItems,
                    'deliverToClient' => true,
                    'fare' => 500,
                    'tradable' => false,
                    'paymentMethodId' => 1,
                    'paidBySender' => false,
                    'receivingLocation' => [
                        'countryCode' => $waybillData['receiving_country_code'] ?? 'SA',
                        'cityId' => \App\Models\City::findOrFail($waybillData['receiving_city_id'])->bayan_id,
                        'address' => $waybillData['receiving_address'] ?? 'الرياض'
                    ],
                    'deliveryLocation' => [
                        'countryCode' => $waybillData['delivery_country_code'] ?? 'SA',
                        'cityId' => \App\Models\City::findOrFail($waybillData['delivery_city_id'])->bayan_id,
                        'address' => $waybillData['delivery_address'] ?? 'الرياض'
                    ]
                ];
            }
        }

        return $data;
    }

    public function show(Trip $trip)
    {
        $trip->load(['vehicle', 'driver', 'extraDriver', 'waybills']);
        return view('trips.show', compact('trip'));
    }

    public function edit(Trip $trip)
    {
        $vehicles = Vehicle::whereHas('driver', function ($query) {
            return $query->where('user_id', Auth::id());
        })->get();
        $drivers = Driver::where('user_id', Auth::id())->get();
        $cities = City::where('country_code', 'SA');
        $goodTypes = GoodType::all();
        $paymentMethods = DocPaymentMethod::all();
        $unites = ItemUnit::all();

        return view('trips.edit', compact('trip', 'vehicles', 'drivers', 'cities', 'goodTypes', 'paymentMethods', 'unites'));
    }

    public function update(Request $request, Trip $trip)
    {
        // Log the incoming request data
        Log::info('Trip update request received', [
            'trip_id' => $trip->id,
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'received_date' => 'required|date',
            'expected_delivery_date' => 'required|date|after:received_date',
            'waybills' => ['required', 'array', 'min:1', new CityCountryCodeValidation()],
        ]);

        // Get all unique city IDs from waybills
        $cityIds = collect($request->waybills)
            ->flatMap(fn($waybill) => [
                $waybill['sender_city_id'],
                $waybill['recipient_city_id']
            ])
            ->unique()
            ->values()
            ->toArray();

        // Preload cities with their regions
        $cities = City::whereIn('id', $cityIds)
            ->get()
            ->keyBy('id');

        // Modify the waybills array directly in the request
        $request->merge([
            'waybills' => collect($request->waybills)
                ->map(function ($waybill) use ($cities) {
                    $init_sender_address = City::findOrFail($waybill['sender_city_id']);
                    if($init_sender_address) {
                        $sender_address =  $init_sender_address->{app()->getLocale().'_name'};
                    } else {
                        $sender_address = null;
                    }

                    $init_recipient_address = City::findOrFail($waybill['recipient_city_id']);
                    if($init_recipient_address) {
                        $recipient_address =  $init_recipient_address->{app()->getLocale().'_name'};
                    } else {
                        $recipient_address = null;
                    }
                    return array_merge($waybill, [
                        'sender_country_code' => $cities[$waybill['sender_city_id']]->region->country_code,
                        'recipient_country_code' => $cities[$waybill['recipient_city_id']]->region->country_code,
                        'receiving_country_code' => $cities[$waybill['sender_city_id']]->region->country_code,
                        'receiving_city_id' => $waybill['sender_city_id'],
                        'receiving_address' => $sender_address ?? null,
                        'delivery_country_code' => $cities[$waybill['recipient_city_id']]->region->country_code,
                        'delivery_city_id' => $waybill['recipient_city_id'],
                        'delivery_address' => $recipient_address ?? null,
                    ]);
                })
                ->toArray()
        ]);

        DB::beginTransaction();
        try {
            // Update trip record
            $trip->update([
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $request->driver_id,
                'extra_driver_id' => $request->extra_driver_id,
                'received_date' => $request->received_date,
                'expected_delivery_date' => $request->expected_delivery_date,
                'notes' => $request->notes ?? null,
            ]);

            Log::info('Trip updated', ['trip_id' => $trip->id]);

            // Handle waybills update
            $existingWaybillIds = [];
            $updatedWaybillIds = [];

            if (!is_null($request->waybills)) {
                foreach ($request->waybills as $index => $waybillData) {
                    $init_sender_address = City::findOrFail($waybillData['sender_city_id']);
                    if($init_sender_address) {
                        $sender_address =  $init_sender_address->{app()->getLocale().'_name'};
                    } else {
                        $sender_address = null;
                    }

                    $init_recipient_address = City::findOrFail($waybillData['recipient_city_id']);
                    if($init_recipient_address) {
                        $recipient_address =  $init_recipient_address->{app()->getLocale().'_name'};
                    } else {
                        $recipient_address = null;
                    }
                    // Separate waybill data from item data
                    $waybillOnlyData = [
                        'sender_name' => $waybillData['sender_name'] ?? $this->defaultSenderName,
                        'sender_phone' => '+966537122999',
                        'sender_country_code' => City::findOrfail($waybillData['sender_city_id'])->country_code,
                        'sender_city_id' => $waybillData['sender_city_id'],
                        'sender_address' => $sender_address,
                        'sender_notes' => $waybillData['sender_notes'] ?? null,
                        'recipient_name' => $waybillData['recipient_name'] ?? $this->defaultRecipientName,
                        'recipient_phone' => '+966537122999',
                        'recipient_country_code' => City::findOrfail($waybillData['recipient_city_id'])->country_code,
                        'recipient_city_id' => $waybillData['recipient_city_id'],
                        'recipient_address' => $recipient_address,
                        'recipient_notes' => $waybillData['recipient_notes'] ?? null,
                        'deliver_to_client' => true,
                        'fare' => 500,
                        'tradable' => false,
                        'extra_charges' => $waybillData['extra_charges'] ?? null,
                        'payment_method_id' => 1,
                        'payment_comment' => $waybillData['payment_comment'] ?? null,
                        'paid_by_sender' => false,
                        'receiving_country_code' => City::findOrfail($waybillData['recipient_city_id'])->country_code,
                        'receiving_city_id' => $waybillData['receiving_city_id'],
                        'receiving_address' => $waybillData['receiving_address'],
                        'delivery_country_code' => City::findOrfail($waybillData['recipient_city_id'])->country_code,
                        'delivery_city_id' => $waybillData['delivery_city_id'],
                        'delivery_address' => $waybillData['delivery_address'],
                        'status' => 'active',
                    ];

                    // Check if this is an existing waybill or new one
                    if (isset($waybillData['id']) && $waybillData['id']) {
                        // Update existing waybill
                        $waybill = $trip->waybills()->findOrFail($waybillData['id']);
                        $waybill->update($waybillOnlyData);
                        $updatedWaybillIds[] = $waybill->id;

                        // Update or create waybill items
                        if (isset($waybillData['quantity']) && $waybillData['quantity']) {
                            $itemData = [
                                'unit_id' => $waybillData['unite'] ?? 1,
                                'valid' => $waybillData['valid'] ?? true,
                                'quantity' => $waybillData['quantity'],
                                'price' => 1500,
                                'good_type_id' => $waybillData['good_type_id'],//\App\Models\GoodType::findOrFail($waybillData['good_type_id'])->bayan_id,
                                'weight' => $waybillData['weight'] ?? 0,
                                'dimensions' => $waybillData['dimensions'] ?? '',
                                'dangerous_code' => $waybillData['dangerous_code'] ?? null,
                                'item_number' => '',
                            ];

                            // Update or create the first item
                            $existingItem = $waybill->items()->first();
                            if ($existingItem) {
                                $existingItem->update($itemData);
                            } else {
                                $waybill->items()->create($itemData);
                            }
                        }
                    } else {
                        // Create new waybill
                        $waybill = $trip->waybills()->create($waybillOnlyData);
                        $updatedWaybillIds[] = $waybill->id;

                        // Create waybill items if they exist
                        if (isset($waybillData['quantity']) && $waybillData['quantity']) {
                            $itemData = [
                                'unit_id' => $waybillData['unite'] ?? 1,
                                'valid' => $waybillData['valid'] ?? true,
                                'quantity' => $waybillData['quantity'],
                                'price' => 1500,
                                'good_type_id' => $waybillData['good_type_id'],//\App\Models\GoodType::findOrFail($waybillData['good_type_id'])->bayan_id,
                                'weight' => $waybillData['weight'] ?? 0,
                                'dimensions' => $waybillData['dimensions'] ?? '',
                                'dangerous_code' => $waybillData['dangerous_code'] ?? null,
                                'item_number' => '',
                            ];

                            $waybill->items()->create($itemData);
                        }
                    }
                }
            }

            // Remove waybills that are no longer in the request
            $trip->waybills()->whereNotIn('id', $updatedWaybillIds)->delete();

            // If trip has significant changes, we might need to re-submit to Bayan
            // For now, we'll just log this - you can implement re-submission logic if needed
            if ($trip->bayan_trip_id) {
                Log::info('Trip with Bayan ID updated - may need re-submission', [
                    'trip_id' => $trip->id,
                    'bayan_trip_id' => $trip->bayan_trip_id
                ]);
            }

            DB::commit();

            Log::info('Trip update completed successfully', ['trip_id' => $trip->id]);

            return redirect()->route('trips.show', $trip)
                ->with('success', __('messages.trip_updated_successfully'));

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Trip update failed', [
                'trip_id' => $trip->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors(['error' => __('messages.failed_to_update_trip', ['error' => $e->getMessage()])]);
        }
    }


    public function destroy(Trip $trip)
    {
        $trip->delete();
        return redirect()->route('trips.index')
            ->with('success', __('messages.trip_deleted_successfully'));
    }

    /**
     * Update vehicle or driver for existing trip in Bayan system
     */
    public function updateVehicleOrDriver(Request $request, Trip $trip)
    {
        // Validate the request
        $request->validate([
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'extra_driver_id' => 'nullable|exists:drivers,id',
        ]);

        // Check if trip has Bayan trip ID
        if (!$trip->bayan_trip_id) {
            return response()->json([
                'success' => false,
                'message' => __('messages.trip_not_synchronized')
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Prepare the data for Bayan API
            $bayanData = [
                'tripId' => $trip->bayan_trip_id
            ];

            // Update vehicle if provided
            if ($request->vehicle_id) {
                $vehicle = Vehicle::with('plateType')->find($request->vehicle_id);
                $bayanData['vehicle'] = [
                    'plateTypeId' => $vehicle->plate_type_id ?? 2,
                    'vehiclePlate' => [
                        'rightLetter' => $vehicle->plate_right_letter ?? 'أ',
                        'middleLetter' => $vehicle->plate_middle_letter ?? 'ر',
                        'leftLetter' => $vehicle->plate_left_letter ?? 'ه',
                        'number' => $vehicle->plate_number ?? '8365'
                    ]
                ];
            }

            // Update main driver if provided
            if ($request->driver_id) {
                $driver = Driver::find($request->driver_id);
                $bayanData['driver'] = [
                    'identityNumber' => $driver->id_number ?? '2242703805',
                    'issueNumber' => intval($driver->version_number ?? 13),
                    'mobile' => $driver->driver_phone ?? '+966556573410'
                ];
            }

            // Update extra driver if provided
            if ($request->extra_driver_id) {
                $extraDriver = Driver::find($request->extra_driver_id);
                $bayanData['extraDriver'] = [
                    'identityNumber' => $extraDriver->id_number ?? '2242703805',
                    'issueNumber' => intval($extraDriver->version_number ?? 13),
                    'mobile' => $extraDriver->driver_phone ?? '+966556573410'
                ];
            }

            Log::info('Updating vehicle/driver for trip', [
                'trip_id' => $trip->id,
                'bayan_trip_id' => $trip->bayan_trip_id,
                'bayan_data' => $bayanData
            ]);

            // Send update to Bayan API
            $bayanResponse = $this->bayanApiService->updateVehicleOrDriver($bayanData);

            Log::info('Bayan API update response', [
                'trip_id' => $trip->id,
                'response' => $bayanResponse
            ]);

            // Update local trip record
            $updateData = [];
            if ($request->vehicle_id) {
                $updateData['vehicle_id'] = $request->vehicle_id;
            }
            if ($request->driver_id) {
                $updateData['driver_id'] = $request->driver_id;
            }
            if ($request->extra_driver_id) {
                $updateData['extra_driver_id'] = $request->extra_driver_id;
            }

            if (!empty($updateData)) {
                $trip->update($updateData);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => __('messages.vehicle_driver_updated_successfully'),
                'bayan_response' => $bayanResponse
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Failed to update vehicle/driver', [
                'trip_id' => $trip->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => __('messages.failed_to_update_vehicle_driver', ['error' => $e->getMessage()])
            ], 500);
        }
    }

    public function getVehicleAndDriver(Trip $trip) {
        // Check if trip exists
        if (!$trip) {
            return response()->json([
                'success' => false,
                'message' => __('messages.trip_not_found')
            ], 404);
        }

        // Get drivers and vehicles for the user who owns the trip
        $drivers = $trip->user->drivers ?? [];
        $driverIds = $drivers->pluck('id')->toArray();
        $vehicles = Vehicle::whereIn('driver_id', $driverIds)->get();

        return response()->json([
            'success' => true,
            'drivers' => $drivers,
            'vehicles' => $vehicles,
            'current_vehicle_id' => $trip->vehicle_id,
            'current_driver_id' => $trip->driver_id,
            'current_extra_driver_id' => $trip->extra_driver_id
        ]);
    }

    public function printTrip(Trip $trip)
    {
        try {
            // Check if trip has Bayan trip ID
            if (!$trip->bayan_trip_id) {
                return back()->withErrors(['error' => __('messages.trip_not_synchronized')]);
            }

            Log::info('Requesting trip PDF from Bayan API', [
                'trip_id' => $trip->id,
                'bayan_trip_id' => $trip->bayan_trip_id
            ]);

            // Get PDF from Bayan API
            $pdfContent = $this->bayanApiService->getTripPdf($trip->bayan_trip_id);

            Log::info('Trip PDF retrieved successfully', [
                'trip_id' => $trip->id,
                'pdf_size' => strlen($pdfContent)
            ]);

            // Return PDF file as download
            return response($pdfContent, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="trip_' . $trip->bayan_trip_id . '.pdf"')
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');

        } catch (\Exception $e) {
            Log::error('Failed to print trip', [
                'trip_id' => $trip->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors(['error' => __('messages.failed_to_generate_trip_pdf', ['error' => $e->getMessage()])]);
        }
    }

    public function handlePostCreationActions(Request $request, Trip $trip)
    {
        try {
            $request->validate([
                'action' => 'required|in:print,whatsapp,both',
            ]);

            if (!$trip->bayan_trip_id) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.trip_not_synchronized')
                ], 400);
            }

            Log::info('Handling post-creation actions for trip', [
                'trip_id' => $trip->id,
                'action' => $request->action,
                'user_id' => Auth::id()
            ]);

            $fileName = 'trip_' . $trip->bayan_trip_id . '.pdf';
            $response = [
                'success' => true,
                'message' => __('messages.action_completed_successfully'),
                'actions' => []
            ];

            if (in_array($request->action, ['whatsapp', 'both'])) {
                try {
                    $textMeBotService = new \App\Services\TextMeBotService();
                    $user = $trip->user;
                    $phoneNumber = $user->phone;

                    if (!$phoneNumber) {
                        throw new \Exception(__('messages.user_phone_not_configured'));
                    }

                    Log::info('Retrieving PDF for WhatsApp send', [
                        'trip_id' => $trip->id,
                        'bayan_trip_id' => $trip->bayan_trip_id
                    ]);

                    try {
                        $pdfContent = $this->bayanApiService->getTripPdf($trip->bayan_trip_id);
                    } catch (\Exception $pdfException) {
                        Log::error('Failed to retrieve PDF from Bayan API', [
                            'trip_id' => $trip->id,
                            'bayan_trip_id' => $trip->bayan_trip_id,
                            'error' => $pdfException->getMessage()
                        ]);
                        throw new \Exception('Failed to retrieve document: ' . $pdfException->getMessage());
                    }

                    if (empty($pdfContent)) {
                        throw new \Exception('PDF content is empty');
                    }

                    $documentUrl = $this->saveAndGetPublicDocumentUrl($pdfContent, $fileName);

                    Log::info('Document URL generated for WhatsApp', [
                        'trip_id' => $trip->id,
                        'document_url' => $documentUrl
                    ]);

                    $message = __('messages.whatsapp_document_message', [
                        'bayan_trip_id' => $trip->bayan_trip_id
                    ]);

                    Log::info('Sending document to WhatsApp', [
                        'trip_id' => $trip->id,
                        'recipient' => $phoneNumber,
                        'document_url' => $documentUrl
                    ]);

                    $whatsappResponse = $textMeBotService->sendDocumentWithMessage(
                        $phoneNumber,
                        $documentUrl,
                        $message,
                        $fileName
                    );

                    $response['actions']['whatsapp'] = [
                        'status' => 'sent',
                        'recipient' => $phoneNumber,
                    ];

                    Log::info('Trip document sent via WhatsApp successfully', [
                        'trip_id' => $trip->id,
                        'recipient' => $phoneNumber
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to send trip document via WhatsApp', [
                        'trip_id' => $trip->id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);

                    if ($request->action === 'whatsapp') {
                        return response()->json([
                            'success' => false,
                            'message' => __('messages.failed_to_send_whatsapp'),
                            'error' => $e->getMessage()
                        ], 500);
                    }

                    $response['actions']['whatsapp'] = [
                        'status' => 'failed',
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json($response, 200);

        } catch (\Exception $e) {
            Log::error('Failed to handle post-creation actions', [
                'trip_id' => $trip->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => __('messages.failed_to_process_request'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

private function saveAndGetPublicDocumentUrl($pdfContent, $fileName)
    {
        // First save to storage directory
        $storageDirectory = storage_path('app/public/temp-documents');
        $publicDirectory = public_path('storage/temp-documents');

        // Create directories if they don't exist
        if (!is_dir($storageDirectory)) {
            mkdir($storageDirectory, 0755, true);
        }

        // Save to storage directory first
        $storagePath = $storageDirectory . '/' . $fileName;
        file_put_contents($storagePath, $pdfContent);

        if (!file_exists($storagePath)) {
            throw new \Exception('Failed to save document file to storage.');
        }

        $publicUrl = asset('storage/temp-documents/' . $fileName);

        Log::info('Document saved and copied to public storage', [
            'storage_path' => $storagePath,
            'public_url' => $publicUrl
        ]);

        return $publicUrl;
    }
public function quickCreate(Request $request, Vehicle $vehicle)
    {
        $user = Auth::user();

        $documentValidation = $this->documentUsageService->validateDocumentCreation($user);
        if (!$documentValidation['valid']) {
            return back()->with('error', $documentValidation['message']);
        }

        $request->validate([
            'sender_city_id' => 'required|exists:cities,id',
            'recipient_city_id' => 'required|exists:cities,id',
            'unit_id' => 'required|exists:item_units,id',
            'quantity' => 'required|numeric|min:0.1',
            'good_type_id' => 'required|exists:good_types,id',
            'weight' => 'required|numeric|min:0',
            'waybills' => [new CityCountryCodeValidation()],
        ], [
            'sender_city_id.required' => __('validation.custom.sender_city_id.required'),
            'sender_city_id.exists' => __('validation.custom.sender_city_id.exists'),
            'recipient_city_id.required' => __('validation.custom.recipient_city_id.required'),
            'recipient_city_id.exists' => __('validation.custom.recipient_city_id.exists'),
            'unit_id.required' => __('validation.custom.unit_id.required'),
            'unit_id.exists' => __('validation.custom.unit_id.exists'),
            'quantity.required' => __('validation.custom.quantity.required'),
            'quantity.numeric' => __('validation.custom.quantity.numeric'),
            'quantity.min' => __('validation.custom.quantity.min'),
            'good_type_id.required' => __('validation.custom.good_type_id.required'),
            'good_type_id.exists' => __('validation.custom.good_type_id.exists'),
            'weight.required' => __('validation.custom.weight.required'),
            'weight.numeric' => __('validation.custom.weight.numeric'),
            'weight.min' => __('validation.custom.weight.min'),
        ]);

        try {
            Log::info('Quick trip creation started', [
                'vehicle_id' => $vehicle->id,
                'user_id' => Auth::id()
            ]);

            $vehicle->load('driver');

            if (!$vehicle->driver) {
                return back()->with('error', __('messages.vehicle_has_no_driver'));
            }

            $receivedDate = Carbon::now();
            $expectedDeliveryDate = $receivedDate->copy()->addDays(3);


            $senderCityId = $request->sender_city_id;
            $recipientCityId = $request->recipient_city_id;

            $senderCity = City::findOrFail($senderCityId);
            $recipientCity = City::findOrFail($recipientCityId);

            $waybillData = [
                'sender_name' => $this->defaultSenderName,
                'sender_city_id' => $senderCityId,
                'sender_country_code' => $senderCity->country_code,
                'sender_address' => $senderCity->{app()->getLocale().'_name'},
                'sender_notes' => null,
                'recipient_name' => $this->defaultRecipientName,
                'recipient_city_id' => $recipientCityId,
                'recipient_country_code' => $recipientCity->country_code,
                'recipient_address' => $recipientCity->{app()->getLocale().'_name'},
                'recipient_notes' => null,
                'receiving_city_id' => $senderCityId,
                'receiving_country_code' => $senderCity->country_code,
                'receiving_address' => $senderCity->{app()->getLocale().'_name'},
                'delivery_city_id' => $recipientCityId,
                'delivery_country_code' => $recipientCity->country_code,
                'delivery_address' => $recipientCity->{app()->getLocale().'_name'},
                'quantity' => $request->quantity,
                'unite' => $request->unit_id,
                'good_type_id' => \App\Models\GoodType::findOrFail($request->good_type_id)->bayan_id,
                'weight' => $request->weight,
                'dimensions' => $request->dimensions ?? '20x 60',
                'dangerous_code' => $request->dangerous_code ?? '123',
                'valid' => true,
            ];

            $waybills = [$waybillData];

            $validator = Validator::make(
                ['waybills' => $waybills],
                ['waybills' => [new CityCountryCodeValidation()]]
            );

            if ($validator->fails()) {
                return back()->withErrors($validator);
            }

            $request->merge([
                'vehicle_id' => $vehicle->id,
                'driver_id' => $vehicle->driver->id,
                'received_date' => $receivedDate->format('Y-m-d'),
                'expected_delivery_date' => $expectedDeliveryDate->format('Y-m-d'),
                'waybills' => $waybills
            ]);

            DB::beginTransaction();

            $trip = Trip::create([
                'vehicle_id' => $vehicle->id,
                'driver_id' => $vehicle->driver->id,
                'received_date' => $receivedDate,
                'expected_delivery_date' => $expectedDeliveryDate,
                'user_id' => Auth::id(),
            ]);

            Log::info('Local trip created via quick create', ['trip_id' => $trip->id]);

            $bayanData = $this->prepareBayanTripData($request);

            Log::info('Bayan API data prepared for quick trip', [
                'trip_id' => $trip->id,
                'bayan_data' => $bayanData
            ]);

            $bayanResponse = $this->bayanApiService->createTrip($bayanData);

            if (isset($bayanResponse['tripId'])) {
                $trip->update(['bayan_trip_id' => $bayanResponse['tripId']]);
            }

            $waybill = $trip->waybills()->create([
                'sender_name' => $waybillData['sender_name'] ?? $this->defaultSenderName,
                'sender_phone' => '+966537122999',
                'sender_country_code' => $waybillData['sender_country_code'],
                'sender_city_id' => $waybillData['sender_city_id'],
                'sender_address' => $waybillData['sender_address'],
                'sender_notes' => $waybillData['sender_notes'],
                'recipient_name' => $waybillData['recipient_name'] ?? $this->defaultRecipientName,
                'recipient_phone' => '+966537122999',
                'recipient_country_code' => $waybillData['recipient_country_code'],
                'recipient_city_id' => $waybillData['recipient_city_id'],
                'recipient_address' => $waybillData['recipient_address'],
                'recipient_notes' => $waybillData['recipient_notes'],
                'deliver_to_client' => true,
                'fare' => 500,
                'tradable' => false,
                'payment_method_id' => 1,
                'paid_by_sender' => false,
                'receiving_country_code' => $waybillData['receiving_country_code'],
                'receiving_city_id' => $waybillData['receiving_city_id'],
                'receiving_address' => $waybillData['receiving_address'],
                'delivery_country_code' => $waybillData['delivery_country_code'],
                'delivery_city_id' => $waybillData['delivery_city_id'],
                'delivery_address' => $waybillData['delivery_address'],
                'status' => 'active',
            ]);

            if (isset($bayanResponse['waybills'][0]['waybillId'])) {
                $waybill->update([
                    'bayan_waybill_id' => $bayanResponse['waybills'][0]['waybillId']
                ]);
            }

            $itemData = [
                'unit_id' => $request->unit_id,
                'valid' => true,
                'quantity' => $request->quantity,
                'price' => 1500,
                'good_type_id' => $waybillData['good_type_id'],//GoodType::findOrFail($request->good_type_id)->bayan_id,
                'weight' => $request->weight,
                'dimensions' => $request->dimensions ?? '20x 60',
                'dangerous_code' => $request->dangerous_code ?? '123',
                'item_number' => '',
            ];

            $waybill->items()->create($itemData);

            $this->documentUsageService->consumeDocument($user);

            DB::commit();

            Log::info('Quick trip creation completed', ['trip_id' => $trip->id]);

            $usage = $this->documentUsageService->getUserDocumentUsage($user);
            $message = __('messages.trip_created_successfully');
            if (isset($usage['warning'])) {
                $message .= ' ' . $usage['warning'];
            }

            try {
                $textMeBotService = new \App\Services\TextMeBotService();
                $phoneNumber = $user->phone;

                if (!$phoneNumber) {
                    Log::error(__('messages.user_phone_not_configured'));
                    goto ignorewhatsappquick;
                }

                Log::info('Retrieving PDF for WhatsApp send', [
                    'trip_id' => $trip->id,
                    'bayan_trip_id' => $trip->bayan_trip_id
                ]);

                try {
                    $pdfContent = $this->bayanApiService->getTripPdf($trip->bayan_trip_id);
                } catch (\Exception $pdfException) {
                    Log::error('Failed to retrieve PDF from Bayan API', [
                        'trip_id' => $trip->id,
                        'bayan_trip_id' => $trip->bayan_trip_id,
                        'error' => $pdfException->getMessage()
                    ]);
                    goto ignorewhatsappquick;
                }

                if (empty($pdfContent)) {
                    Log::error('PDF content is empty');
                    goto ignorewhatsappquick;
                }

                $fileName = $trip->bayan_trip_id . '.pdf';

                $documentUrl = $this->saveAndGetPublicDocumentUrl($pdfContent, $fileName);

                Log::info('Document URL generated for WhatsApp', [
                    'trip_id' => $trip->id,
                    'document_url' => $documentUrl
                ]);

                $messageWhats = __('messages.whatsapp_document_message', [
                    'bayan_trip_id' => $trip->bayan_trip_id
                ]);

                $message .= ', ' . $messageWhats;

                Log::info('Sending document to WhatsApp', [
                    'trip_id' => $trip->id,
                    'recipient' => $phoneNumber,
                    'document_url' => $documentUrl
                ]);

                $whatsappResponse = $textMeBotService->sendDocumentWithMessage(
                    $phoneNumber,
                    $documentUrl,
                    $messageWhats,
                    $fileName
                );

                Log::info('Trip document sent via WhatsApp successfully', [
                    'trip_id' => $trip->id,
                    'recipient' => $phoneNumber
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send trip document via WhatsApp', [
                    'trip_id' => $trip->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
            ignorewhatsappquick:

            return redirect()->route('trips.show', $trip)
                ->with('success', $message)
                ->with('document_usage', $usage);

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Quick trip creation failed', [
                'vehicle_id' => $vehicle->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $errorDetails = $this->errorHandlerService->getDetailedErrorResponse(
                $e->getMessage(),
                $bayanData ?? []
            );

            return back()->withErrors(['error' => $errorDetails['message']]);
        }
    }
    public function processFileUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,gif,xlsx,xls,docx,doc|max:10240',
        ], [
            'file.required' => 'Please upload a file',
            'file.file' => 'The uploaded file must be valid',
            'file.mimes' => 'Supported formats: PDF, JPG, PNG, GIF, Excel (xlsx, xls), Word (docx, doc)',
            'file.max' => 'File size must not exceed 10MB',
        ]);

        try {
            $file = $request->file('file');

            Log::info('Processing trip file upload', [
                'filename' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'user_id' => Auth::id(),
            ]);

            $result = $this->tripFileProcessorService->processUploadedFile($file);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                    'error' => $result['error'] ?? null,
                ], 422);
            }

            Log::info('File processed successfully', [
                'user_id' => Auth::id(),
                'extracted_data_keys' => array_keys($result['data']),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File processed successfully',
                'data' => $result['data'],
                'file_path' => $result['file_path'],
                'original_filename' => $result['original_filename'],
            ]);

        } catch (\Exception $e) {
            Log::error('Error processing file upload', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the file',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
