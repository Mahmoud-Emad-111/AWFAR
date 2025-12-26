<?php

namespace Database\Seeders;

use App\Models\Card;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Card::create([
            'client_id'         => 1,
            'card_number'       => '1234567890123456',
            'card_holder_name'  => 'John Doe',
            'expiry_date'       => '12/23',
        ]);
    }
}
