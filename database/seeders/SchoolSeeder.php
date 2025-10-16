<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates 20 fake schools.
     */
    public function run(): void
    {
        School::factory(20)->create();
    }
}
