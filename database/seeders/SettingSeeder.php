<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting = Setting::create([
            'logo'                  => 'logo.png',
            'favicon'               => 'favicon.png',
            'driver_commission'     => 10,
            'range_km'              => 2,
            'email'                 => 'admin@admin.com',
            'facebook'              => 'facebook.com',
            'twitter'               => 'twitter.com',
            'instagram'             => 'instagram.com',
            'youtube'               => 'youtube.com',
            'phone'                 => '01122907742',
            'phone_2'               => '01065839463',
            'whats_app'             => '01065839463', // WhatsApp number,
            'working_hours_from'    => now(),
            'working_hours_to'      => now(),
            'price_km'              => 10,
        ]);

        $setting->data()->create([
            'lang_id'       => 1,
            'name'          => 'Awfar-App',
            'address'       => 'Egypt',
            'description'   => 'Awfar-App',
        ]);

        $setting->data()->create([
            'lang_id'       => 2,
            'name'          => 'أوفر-اب',
            'address'       => 'مصر',
            'description'   => 'أوفر-اب',
        ]);
    }
}
