<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class TripErrorHandlerService
{
    protected $fieldMappings = [
        'plateTypeId' => 'vehicle.plateTypeId',
        'vehiclePlate' => 'vehicle.vehiclePlate',
        'rightLetter' => 'vehicle.vehiclePlate.rightLetter',
        'middleLetter' => 'vehicle.vehiclePlate.middleLetter',
        'leftLetter' => 'vehicle.vehiclePlate.leftLetter',
        'number' => 'vehicle.vehiclePlate.number',
        'identityNumber' => 'driver.identityNumber',
        'issueNumber' => 'driver.issueNumber',
        'mobile' => 'driver.mobile',
        'receivedDate' => 'receivedDate',
        'expectedDeliveryDate' => 'expectedDeliveryDate',
        'goodTypeId' => 'waybill.items.goodTypeId',
        'unitId' => 'waybill.items.unitId',
        'quantity' => 'waybill.items.quantity',
        'weight' => 'waybill.items.weight',
        'dimensions' => 'waybill.items.dimensions',
        'dangerousCode' => 'waybill.items.dangerousCode',
        'sender' => 'waybill.sender',
        'recipient' => 'waybill.recipient',
        'cityId' => 'waybill.location.cityId',
        'countryCode' => 'waybill.location.countryCode',
        'paymentMethodId' => 'waybill.paymentMethodId',
        'name' => 'waybill.sender.name|waybill.recipient.name',
        'phone' => 'waybill.sender.phone|waybill.recipient.phone',
        'address' => 'waybill.sender.address|waybill.recipient.address',
        'moi' => 'carrier.moi',
        'type' => 'carrier.type',
        'operationCard' => 'vehicle.operationCard', // Add this
        'card' => 'vehicle.operationCard', // Add this
        'today' => 'receivedDate',
    ];

    protected $errorPatterns = [
        '/invalid\s+(?:driver\s+)?identitynumber/i' => 'driver.identityNumber',
        '/invalid\s+(?:driver\s+)?issuenumber/i' => 'driver.issueNumber',
        '/invalid\s+(?:extra\s+)?driver/i' => 'driver',
        '/invalid\s+vehicle\s+plate/i' => 'vehicle.vehiclePlate',
        '/invalid\s+plate\s+type/i' => 'vehicle.plateTypeId',
        '/invalid\s+plate\s+number/i' => 'vehicle.vehiclePlate.number',
        '/invalid\s+plate\s+letter/i' => 'vehicle.vehiclePlate',
        '/invalid\s+received\s+date/i' => 'receivedDate',
        '/receivedDate.*must.*be.*not.*earlier.*than.*today/i' => 'receivedDate', // Add this pattern
        '/received.*date.*must.*not.*be.*earlier.*than.*today/i' => 'receivedDate', // Add alternative pattern
        '/date.*must.*not.*be.*earlier.*than.*today/i' => 'receivedDate', // Add general pattern
        '/invalid\s+expected.*delivery.*date/i' => 'expectedDeliveryDate',
        '/invalid\s+good\s+type/i' => 'goodTypeId',
        '/invalid\s+unit/i' => 'unitId',
        '/invalid\s+quantity/i' => 'quantity',
        '/invalid\s+weight/i' => 'weight',
        '/invalid\s+dimensions/i' => 'dimensions',
        '/invalid\s+dangerous\s+code/i' => 'dangerousCode',
        '/invalid\s+(?:sender|recipient)\s+name/i' => 'name',
        '/invalid\s+(?:sender|recipient)\s+phone/i' => 'phone',
        '/invalid\s+(?:sender|recipient)\s+(?:city|address)/i' => 'address',
        '/invalid\s+city/i' => 'cityId',
        '/invalid\s+country/i' => 'countryCode',
        '/invalid\s+payment\s+method/i' => 'paymentMethodId',
        '/moi.*invalid/i' => 'carrier.moi',
        '/company.*type.*invalid/i' => 'carrier.type',
        '/duplicate.*trip/i' => 'trip',
        '/trip.*exists/i' => 'trip',
        '/waybill.*missing/i' => 'waybill',
        '/item.*missing/i' => 'waybill.items',
        '/phone\s+number/i' => 'mobile',
        '/date\s+format/i' => 'receivedDate|expectedDeliveryDate',
        '/required\s+field/i' => 'required_field',
        '/operation.*card.*not.*found/i' => 'vehicle.operationCard',
        '/card.*not.*found/i' => 'vehicle.operationCard',
        '/operation.*card.*expired/i' => 'vehicle.operationCard',
        '/card.*expired/i' => 'vehicle.operationCard',
        '/operation.*card.*invalid/i' => 'vehicle.operationCard',
        '/card.*invalid/i' => 'vehicle.operationCard',
    ];

    protected $messagePatterns = [
        '/invalid.*identitynumber|issuenumber/i' => 'trips.errors.invalid_driver_identity',
        '/invalid\s+vehicle.*plate/i' => 'trips.errors.invalid_vehicle_plate',
        '/invalid\s+received\s+date/i' => 'trips.errors.invalid_received_date',
        '/receivedDate.*must.*be.*not.*earlier.*than.*today/i' => 'trips.errors.received_date_earlier_than_today', // Add this
        '/received.*date.*must.*not.*be.*earlier.*than.*today/i' => 'trips.errors.received_date_earlier_than_today', // Add alternative
        '/invalid\s+expected.*delivery.*date/i' => 'trips.errors.invalid_delivery_date',
        '/invalid\s+good\s+type/i' => 'trips.errors.invalid_good_type',
        '/duplicate.*trip/i' => 'trips.errors.duplicate_trip',
        '/phone\s+number/i' => 'trips.errors.invalid_phone_number',
        // Add operation card message patterns
        '/operation.*card.*not.*found/i' => 'trips.errors.operation_card_not_found',
        '/card.*not.*found/i' => 'trips.errors.operation_card_not_found',
        '/operation.*card.*expired/i' => 'trips.errors.operation_card_expired',
        '/card.*expired/i' => 'trips.errors.operation_card_expired',
        '/operation.*card.*invalid/i' => 'trips.errors.operation_card_invalid',
        '/OPERATION_CARD_NOT_FOUND/i' => 'trips.errors.operation_card_not_found', // Specific to your error
    ];

    public function parseError(string $errorMessage, array $requestData = []): array
    {
        Log::info('Parsing Bayan API error', [
            'error' => $errorMessage,
            'request_keys' => array_keys($requestData)
        ]);

        $normalizedError = $this->normalizeErrorMessage($errorMessage);

        // First, try to find a matching error pattern
        $matchedField = $this->matchErrorField($normalizedError);
        $matchedMessage = $this->matchErrorMessage($normalizedError);

        $errorTranslationKey = $matchedMessage ?? 'trips.errors.general_error';
        $affectedField = $matchedField ?? $this->extractFieldFromError($normalizedError);

        $userMessage = $this->getLocalizedMessage($errorTranslationKey, $affectedField, $normalizedError);

        return [
            'success' => false,
            'message' => $userMessage,
            'affected_field' => $affectedField,
            'original_error' => $errorMessage,
            'translation_key' => $errorTranslationKey,
        ];
    }

    protected function normalizeErrorMessage(string $message): string
    {
        $message = strtolower($message);
        $message = preg_replace('/[\'"{}]/', '', $message);
        $message = preg_replace('/\s+/', ' ', $message);

        return trim($message);
    }

    protected function matchErrorField(string $normalizedError): ?string
    {
        foreach ($this->errorPatterns as $pattern => $fieldKey) {
            if (preg_match($pattern, $normalizedError)) {
                return $fieldKey;
            }
        }

        return null;
    }

    protected function matchErrorMessage(string $normalizedError): ?string
    {
        foreach ($this->messagePatterns as $pattern => $translationKey) {
            if (preg_match($pattern, $normalizedError)) {
                return $translationKey;
            }
        }

        return null;
    }

    protected function extractFieldFromError(string $error): ?string
    {
        $fieldKeywords = array_keys($this->fieldMappings);

        foreach ($fieldKeywords as $keyword) {
            if (stripos($error, $keyword) !== false) {
                return $this->fieldMappings[$keyword];
            }
        }

        // Common field name extraction
        if (preg_match('/(\w+)\s+(?:is\s+)?invalid|(?:invalid|bad|wrong)\s+(\w+)/', $error, $matches)) {
            $fieldName = $matches[1] ?? $matches[2] ?? null;
            if ($fieldName && isset($this->fieldMappings[$fieldName])) {
                return $this->fieldMappings[$fieldName];
            }
        }

        // Specific pattern for "must be not earlier than today"
        if (preg_match('/(receivedDate|received.*date).*must.*be.*not.*earlier.*than.*today/i', $error, $matches)) {
            return 'receivedDate';
        }

        return null;
    }

    protected function getLocalizedMessage(string $translationKey, ?string $affectedField, string $originalError): string
    {
        $locale = app()->getLocale();

        if (__($translationKey) !== $translationKey) {
            $baseMessage = __($translationKey);
        } else {
            $baseMessage = $this->getGenericMessage($affectedField, $locale);
        }

        return $baseMessage;
    }

    protected function getGenericMessage(?string $affectedField, string $locale): string
    {
        if (!$affectedField) {
            return __('trips.errors.general_error');
        }

        $fieldDisplayName = $this->getFieldDisplayName($affectedField, $locale);

        if ($locale === 'ar') {
            return "خطأ في: $fieldDisplayName. يرجى التحقق من البيانات المدخلة.";
        } elseif ($locale === 'ur') {
            return "میں خرابی: $fieldDisplayName۔ براہ کرم درج کردہ ڈیٹا کی جانچ کریں۔";
        }

        return "Error in: $fieldDisplayName. Please verify the entered data.";
    }

    protected function getFieldDisplayName(string $fieldKey, string $locale): string
    {
        $displayNames = [
            'en' => [
                'vehicle.plateTypeId' => 'Vehicle Plate Type',
                'vehicle.vehiclePlate' => 'Vehicle Plate',
                'vehicle.vehiclePlate.rightLetter' => 'Plate Right Letter',
                'vehicle.vehiclePlate.middleLetter' => 'Plate Middle Letter',
                'vehicle.vehiclePlate.leftLetter' => 'Plate Left Letter',
                'vehicle.vehiclePlate.number' => 'Plate Number',
                'vehicle.operationCard' => 'Vehicle Operation Card', // Add this
                'driver.identityNumber' => 'Driver Identity Number',
                'driver.issueNumber' => 'Driver Issue Number',
                'driver.mobile' => 'Driver Mobile',
                'receivedDate' => 'Received Date',
                'expectedDeliveryDate' => 'Expected Delivery Date',
                'goodTypeId' => 'Good Type',
                'unitId' => 'Unit',
                'quantity' => 'Quantity',
                'weight' => 'Weight',
                'dimensions' => 'Dimensions',
                'dangerousCode' => 'Dangerous Code',
                'waybill.sender' => 'Sender Information',
                'waybill.recipient' => 'Recipient Information',
                'cityId' => 'City',
                'countryCode' => 'Country',
                'paymentMethodId' => 'Payment Method',
                'carrier.moi' => 'Company MOI',
                'carrier.type' => 'Carrier Type',
            ],
            'ar' => [
                'vehicle.plateTypeId' => 'نوع لوحة المركبة',
                'vehicle.vehiclePlate' => 'لوحة المركبة',
                'vehicle.vehiclePlate.rightLetter' => 'حرف اللوحة الأيمن',
                'vehicle.vehiclePlate.middleLetter' => 'حرف اللوحة الأوسط',
                'vehicle.vehiclePlate.leftLetter' => 'حرف اللوحة الأيسر',
                'vehicle.vehiclePlate.number' => 'رقم اللوحة',
                'vehicle.operationCard' => 'بطاقة تشغيل المركبة', // Add this
                'driver.identityNumber' => 'رقم هوية السائق',
                'driver.issueNumber' => 'رقم إصدار السائق',
                'driver.mobile' => 'جوال السائق',
                'receivedDate' => 'تاريخ الاستقبال',
                'expectedDeliveryDate' => 'تاريخ التسليم المتوقع',
                'goodTypeId' => 'نوع البضاعة',
                'unitId' => 'وحدة القياس',
                'quantity' => 'الكمية',
                'weight' => 'الوزن',
                'dimensions' => 'الأبعاد',
                'dangerousCode' => 'رمز الخطر',
                'waybill.sender' => 'بيانات المرسل',
                'waybill.recipient' => 'بيانات المستقبل',
                'cityId' => 'المدينة',
                'countryCode' => 'الدولة',
                'paymentMethodId' => 'طريقة الدفع',
                'carrier.moi' => 'رقم السجل التجاري',
                'carrier.type' => 'نوع الناقل',
            ],
            'ur' => [
                'vehicle.plateTypeId' => 'گاڑی پلیٹ کی قسم',
                'vehicle.vehiclePlate' => 'گاڑی پلیٹ',
                'vehicle.vehiclePlate.rightLetter' => 'پلیٹ دائیں حرف',
                'vehicle.vehiclePlate.middleLetter' => 'پلیٹ درمیانی حرف',
                'vehicle.vehiclePlate.leftLetter' => 'پلیٹ بائیں حرف',
                'vehicle.vehiclePlate.number' => 'پلیٹ نمبر',
                'vehicle.operationCard' => 'گاڑی آپریشن کارڈ', // Add this
                'driver.identityNumber' => 'ڈرائیور شناخت نمبر',
                'driver.issueNumber' => 'ڈرائیور جاری نمبر',
                'driver.mobile' => 'ڈرائیور موبائل',
                'receivedDate' => 'موصول ہونے کی تاریخ',
                'expectedDeliveryDate' => 'متوقع تسلیم کی تاریخ',
                'goodTypeId' => 'سامان کی قسم',
                'unitId' => 'پیمائش کی یونٹ',
                'quantity' => 'مقدار',
                'weight' => 'وزن',
                'dimensions' => 'طول و عرض',
                'dangerousCode' => 'خطرناک کوڈ',
                'waybill.sender' => 'بھیجنے والے کی معلومات',
                'waybill.recipient' => 'وصول کنندہ کی معلومات',
                'cityId' => 'شہر',
                'countryCode' => 'ملک',
                'paymentMethodId' => 'ادائیگی کا طریقہ',
                'carrier.moi' => 'کمپنی MOI',
                'carrier.type' => 'نقل کار کی قسم',
            ],
        ];

        $fieldKey = str_replace('|', '.', $fieldKey);

        return $displayNames[$locale][$fieldKey] ?? $fieldKey;
    }

    public function getDetailedErrorResponse(string $errorMessage, array $requestData = []): array
    {
        $parsedError = $this->parseError($errorMessage, $requestData);

        $errorDetails = [
            'message' => $parsedError['message'],
            'affected_field' => $parsedError['affected_field'],
            'suggestions' => $this->getErrorSuggestions($parsedError['affected_field']),
        ];

        Log::warning('Trip creation failed with detailed error', $errorDetails);

        return $errorDetails;
    }

    protected function getErrorSuggestions(?string $affectedField): array
    {
        $locale = app()->getLocale();

        $suggestions = [
            'en' => [
                'vehicle.plateTypeId' => 'Please ensure the vehicle plate type is correctly selected.',
                'vehicle.vehiclePlate' => 'Please verify all vehicle plate characters and number.',
                'vehicle.operationCard' => 'The vehicle operation card may be expired or invalid. Please check the vehicle documents and try again.', // Add this
                'driver.identityNumber' => 'Please verify the driver identity number format.',
                'driver.issueNumber' => 'Please verify the driver issue/version number.',
                'receivedDate' => 'Please ensure the received date is valid and in correct format.',
                'expectedDeliveryDate' => 'Expected delivery date must be after received date.',
                'goodTypeId' => 'Please select a valid good type from the list.',
                'paymentMethodId' => 'Please select a valid payment method.',
            ],
            'ar' => [
                'vehicle.plateTypeId' => 'يرجى التأكد من اختيار نوع لوحة المركبة بشكل صحيح.',
                'vehicle.vehiclePlate' => 'يرجى التحقق من جميع أحرف ورقم لوحة المركبة.',
                'vehicle.operationCard' => 'بطاقة تشغيل المركبة قد تكون منتهية الصلاحية أو غير صالحة. يرجى التحقق من وثائق المركبة والمحاولة مرة أخرى.', // Add this
                'driver.identityNumber' => 'يرجى التحقق من صيغة رقم هوية السائق.',
                'driver.issueNumber' => 'يرجى التحقق من رقم إصدار/إصدار السائق.',
                'receivedDate' => 'يرجى التأكد من أن تاريخ الاستقبال صحيح وبصيغة صحيحة.',
                'expectedDeliveryDate' => 'يجب أن يكون تاريخ التسليم المتوقع بعد تاريخ الاستقبال.',
                'goodTypeId' => 'يرجى تحديد نوع بضاعة صحيح من القائمة.',
                'paymentMethodId' => 'يرجى تحديد طريقة دفع صحيحة.',
            ],
            'ur' => [
                'vehicle.plateTypeId' => 'براہ کرم اس بات کو یقینی بنائیں کہ گاڑی پلیٹ کی قسم صحیح طریقے سے منتخب ہے۔',
                'vehicle.vehiclePlate' => 'براہ کرم گاڑی پلیٹ کے تمام حروف اور نمبر کی تصدیق کریں۔',
                'vehicle.operationCard' => 'گاڑی کا آپریشن کارڈ ختم ہو سکتا ہے یا غلط ہو سکتا ہے۔ براہ کرم گاڑی کے دستاویزات چیک کریں اور دوبارہ کوشش کریں۔', // Add this
                'driver.identityNumber' => 'براہ کرم ڈرائیور شناخت نمبر کی شکل کی تصدیق کریں۔',
                'driver.issueNumber' => 'براہ کرم ڈرائیور جاری / ورژن نمبر کی تصدیق کریں۔',
                'receivedDate' => 'براہ کرم اس بات کو یقینی بنائیں کہ موصول ہونے کی تاریخ درست ہے اور صحیح شکل میں ہے۔',
                'expectedDeliveryDate' => 'متوقع تسلیم کی تاریخ موصول ہونے کی تاریخ سے بعد میں ہونی چاہیے۔',
                'goodTypeId' => 'براہ کرم فہرست سے ایک درست سامان کی قسم منتخب کریں۔',
                'paymentMethodId' => 'براہ کرم ایک درست ادائیگی کا طریقہ منتخب کریں۔',
            ],
        ];

        if (!$affectedField) {
            return [];
        }

        return $suggestions[$locale][$affectedField] ? [$suggestions[$locale][$affectedField]] : [];
    }
}
