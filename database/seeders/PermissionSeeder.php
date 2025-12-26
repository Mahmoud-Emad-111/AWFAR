<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [

            'users', 'create_user', 'edit_user', 'show_user', 'delete_user',
            'permissions', 'create_permission', 'edit_permission', 'show_permission', 'delete_permission',
            'roles', 'create_role', 'edit_role', 'show_role', 'delete_role',
            'sliders', 'create_slider', 'edit_slider', 'show_slider', 'delete_slider',
            'countries', 'create_country', 'edit_country', 'show_country', 'delete_country',
            'states', 'create_state', 'edit_state', 'show_state', 'delete_state',
            'cities', 'create_city', 'edit_city', 'show_city', 'delete_city',
            'categories', 'create_category', 'edit_category', 'show_category', 'delete_category',
            'posts', 'create_post', 'edit_post', 'show_post', 'delete_post',
            'comments', 'create_comment', 'edit_comment', 'show_comment', 'delete_comment',
            'companies', 'create_company', 'edit_company', 'show_company', 'delete_company',
            'services', 'create_service', 'edit_service', 'show_service', 'delete_service',
            'drivers', 'create_driver', 'edit_driver', 'show_driver', 'delete_driver',
            'clients', 'create_client', 'edit_client', 'show_client', 'delete_client',
            'type_trips', 'create_type_trip', 'edit_type_trip', 'show_type_trip', 'delete_type_trip',
            'trips', 'create_trip', 'edit_trip', 'show_trip', 'delete_trip',
            'notifications' , 'create_notification' , 'edit_notification' , 'show_notification' , 'delete_notification',
            'reports' ,
            'invoices', 'create_invoice', 'edit_invoice', 'show_invoice', 'delete_invoice',
            'coupons', 'create_coupon', 'edit_coupon', 'show_coupon', 'delete_coupon',
            'rates', 'create_rate', 'edit_rate', 'show_rate', 'delete_rate',
            'contacts', 'show_contact', 'delete_contact',
            'settings', 'edit_Setting',
            'abouts', 'edit_about',
            'privacy_polices', 'edit_privacy_policy',
            'terms_conditions', 'edit_terms_condition',


        ];


        foreach ($permissions as $permission) {

            Permission::create(['name' => $permission]);
        }
    }
}
