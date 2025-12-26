<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Contact;
use App\Models\OrderType;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            LanguageSeeder::class,
            PermissionSeeder::class,
            StateSeeder::class,
            StateDataSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
            SliderSeeder::class,
            PrivacyPolicySeeder::class,
            TermsConditionSeeder::class,
            AboutSeeder::class,
            ContactSeeder::class,
            ContactSeeder::class,
            CountrySeeder::class,
            CitySeeder::class,
//            CompanySeeder::class,
//            CompanyDataSeeder::class,
//            ServiceSeeder::class,
//            DriverSeeder::class,
            ClientSeeder::class,
            TypeTripSeeder::class,
            TypeTripDataSeeder::class,
            TripSeeder::class,
            RateSeeder::class,
            CouponSeeder::class,
            InvoiceSeeder::class,
            NotificationSeeder::class,
            CardSeeder::class,
            ReportIssueSeeder::class,
            PaymentMethodSeeder::class,
            DeviceTokenSeeder::class,
        ]);
    }
}
