<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'id_number' => $this->faker->numerify('##########'),
            'version_number' => $this->faker->numberBetween(1, 10),
            'driver_phone' => '+9665' . $this->faker->numerify('#######'),
            'driver_note' => $this->faker->sentence,
            'driver_city' => $this->faker->city,
            'document_number' => $this->faker->unique()->numberBetween(1000, 9999),
        ];
    }
}
