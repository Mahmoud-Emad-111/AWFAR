<?php

namespace Database\Seeders;

use App\Models\TypeTrip;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeTripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TypeTrip::factory()->count(10)->create();
    }
}
