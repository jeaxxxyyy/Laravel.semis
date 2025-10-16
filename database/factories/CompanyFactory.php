<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Company::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'industry' => $this->faker->catchPhrase,
            'ceo' => $this->faker->name('male'), // Use a name, can be simplified to $this->faker->name()
            // Employee count between 100 and 500,000
            'employee_count' => $this->faker->numberBetween(100, 500000),
            // Founding year between 1900 and 2020
            'founding_year' => $this->faker->year('2020'),
        ];
    }
}