<?php

namespace Database\Seeders;

use App\Models\Airport;
use Illuminate\Database\Seeder;

class AirportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates 15 fake airports.
     */
    public function run(): void
    {
        Airport::factory(15)->create();
    }
}