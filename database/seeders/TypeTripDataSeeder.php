<?php

namespace Database\Seeders;

use App\Models\TypeTripData;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeTripDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TypeTripData::factory()->count(10)->create();
    }
}
