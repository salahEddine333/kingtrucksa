<?php

namespace Database\Factories;

use App\Models\PlateType;
use App\Models\VehiclePlateLetter;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    public function definition()
    {
        $plateLetters = VehiclePlateLetter::all()->pluck('name_ar')->toArray();
        $plateTypes = PlateType::all()->pluck('id')->toArray();
        return [
            'plate_number' => $this->faker->numerify('####'),
            'plate_right_letter' => $this->faker->randomElement($plateLetters),
            'plate_middle_letter' => $this->faker->randomElement($plateLetters),
            'plate_left_letter' => $this->faker->randomElement($plateLetters),
            'vehicle_type' => $this->faker->randomElement($plateTypes),
            'vehicle_model' => $this->faker->randomElement(['تويوتا كامري 2023', 'هيونداي النترا 2022', 'نيسان صني 2021']),
        ];
    }
}
