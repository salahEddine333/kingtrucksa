<?php

namespace App\Rules;

use App\Models\City;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CityCountryCodeValidation implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_array($value)) {
            return;
        }

        foreach ($value as $index => $waybill) {
            if (!isset($waybill['sender_city_id']) || !isset($waybill['recipient_city_id'])) {
                continue;
            }

            $senderCityId = $waybill['sender_city_id'];
            $recipientCityId = $waybill['recipient_city_id'];

            // Skip validation if either city is empty (handled by required validation)
            if (empty($senderCityId) || empty($recipientCityId)) {
                continue;
            }

            // Allow same city selection - this is valid
            if ($senderCityId === $recipientCityId) {
                continue;
            }

            $senderCity = City::find($senderCityId);
            $recipientCity = City::find($recipientCityId);

            if (!$senderCity || !$recipientCity) {
                continue;
            }

            $senderIsSA = $senderCity->country_code === 'SA';
            $recipientIsSA = $recipientCity->country_code === 'SA';

            if (!$senderIsSA && !$recipientIsSA) {
                $fail(__('validation.custom.cities_at_least_one_must_be_saudi_arabia', ['index' => $index + 1]));
                break;
            }
        }
    }
}
