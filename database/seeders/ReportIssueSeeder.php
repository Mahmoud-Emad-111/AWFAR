<?php

namespace Database\Seeders;

use App\Models\ReportIssue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReportIssueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ReportIssue::create([
            'trip_id' => 1,
            'issue' => 'The driver was rude',
        ]);
    }
}
