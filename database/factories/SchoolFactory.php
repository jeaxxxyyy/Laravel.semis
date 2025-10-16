<?php

namespace Database\Factories;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\School>
 */
class SchoolFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = School::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Elementary', 'Middle', 'High', 'College', 'University'];
        $type = $this->faker->randomElement($types);

        return [
            'name' => $this->faker->company . ' ' . $type,
            'address' => $this->faker->address,
            'type' => $type,
            // Enrollment count based on school type
            'enrollment_count' => match ($type) {
                'Elementary', 'Middle' => $this->faker->numberBetween(300, 1500),
                'High' => $this->faker->numberBetween(1000, 4000),
                default => $this->faker->numberBetween(5000, 40000),
            },
        ];
    }
}
