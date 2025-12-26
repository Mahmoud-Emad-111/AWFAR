<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('password')->nullable();
            $table->text('address')->nullable();
            $table->string('identity_number')->nullable();
            $table->string('national_id')->nullable();
            $table->string('driving_license')->nullable();
            $table->string('car_license')->nullable();
            $table->boolean('car_mode')->default(false);;
            $table->string('car_model')->nullable();
            $table->string('car_brand')->nullable();
            $table->string('car_color')->nullable();
            $table->string('car_plate_number')->nullable();
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('inactive');
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('pin_code')->nullable();
            $table->string('api_token')->nullable();
            $table->string('work_area')->nullable();
            $table->double('lat')->nullable();
            $table->double('long')->nullable();
            $table->string('device_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
