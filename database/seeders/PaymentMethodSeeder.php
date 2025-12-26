<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentMethod::create([
            'trip_id'       => 1,
            'card_id'       => 1,
            'type'          => 'cash',
            'name'          => 'Cash',
            'description'   => 'Cash payment',
        ]);
    }
}
