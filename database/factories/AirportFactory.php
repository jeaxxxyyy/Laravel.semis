<?php

namespace Database\Factories;

use App\Models\Airport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Airport>
 */
class AirportFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Airport::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->city . ' International Airport',
            // Generate a random 3-letter IATA code
            'iata_code' => $this->faker->unique()->regexify('[A-Z]{3}'),
            'city' => $this->faker->city,
            'country' => $this->faker->country,
            // Capacity between 5 million and 100 million passengers
            'capacity' => $this->faker->numberBetween(5, 100),
        ];
    }
}
