<?php

namespace Database\Factories;

use App\Models\Garage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Garage>
 */
class GarageFactory extends Factory
{


    protected $model = Garage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id'   => 1,
            'addr'      => fake()->address(),
            'lng'       => fake()->randomFloat(6, -82.150000, -82.400000),
            'lat'       => fake()->randomFloat(6, 23.080000, 23.150000),
            'phone'     => fake()->phoneNumber(),
            'img'       => fake()->randomElement(["upload-garage/eoOv6xRLTpGrp4hR2eDtvpQmuiAJ0l9elC3oMqIy.jpg", "upload-garage/AuDKki9OzYLDKN1DvaPrD83X2UNp2jiHyYxJbXm6.jpg"])
        ];
    }
}
