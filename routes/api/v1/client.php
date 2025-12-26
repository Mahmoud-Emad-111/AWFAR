<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\Client\{AuthController,
    ChatController,
    CouponController,
    TripController,
    TypeTripController};
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\TripsPendingController;

Route::group(['prefix' => '/auth'], function () {
    //Route Register
    Route::post('/register', [AuthController::class, "register"]);
    //verify phone
    Route::post('/verify-phone', [AuthController::class, "verifyPhone"]);
    //Route Login
    Route::post('/login', [AuthController::class, "login"]);
    //forgot password
    Route::post('/forgot-password', [AuthController::class, "forgotPassword"]);
    //check code
    Route::post('/check-code', [AuthController::class, "checkCode"]);
    //reset password
    Route::post('/reset-password', [AuthController::class, "resetPassword"]);
    //Reset Code
    Route::post('/Reset-Code', [AuthController::class, "Reset_Code"]);

});
    //type trip
    Route::get('/type-trip', [TypeTripController::class, "index"]);
    Route::get('/type-trip/{id}', [TypeTripController::class, "show"]);

Route::group(['middleware' => 'auth:api'], function () {

    //add details
    Route::post('/add-details', [AuthController::class, "addDetails"]);
    //Route Profile
    Route::get('/profile',[AuthController::class, "profile"]);
    Route::post('/profile', [AuthController::class, "updateProfile"]);
    //Route Logout
    Route::post('/logout', [AuthController::class, "logout"]);
    //change password
    Route::post('/change-password', [AuthController::class, "changePassword"]);
    //delete account
    Route::delete('/delete-account', [AuthController::class, "deleteAccount"]);
    //Route my Cards
    Route::get('/my-cards', [AuthController::class, "myCards"]);
    //Route add card
    Route::post('/add-card', [AuthController::class, "addCard"]);
    //Route Report Issue
    Route::post('/report-issue', [TripController::class, "reportIssue"]);
    //Route Trips
    Route::get('/trips', [TripController::class, "trips"]);
    //Route Trip Details
    Route::get('/trip-details/{id}', [TripController::class, "tripDetails"]);
    //Route Rate Driver And Trip
    Route::post('/rate-driver/{trip_id}/{driver_id}', [TripController::class, "rateDriver"]);
    //Route Request visit place
    Route::post('/request-visit-place', [TripController::class, "requestVisitPlace"]);
    //create trip
    Route::post('/create-trip', [TripController::class, "createTrip"]);
    //cancel trip befor accept by driver
    Route::post('/cancel-trip/{id}', [TripController::class, "cancelTrip"]);
    //cancel trip after accept by driver
    Route::post('/cancel-trip-after-accept/{id}', [TripController::class, "cancelTripAfterAccept"]);
    //chat with driver
    Route::get('/get-message/{trip_id}/{id}', [ChatController::class, "index"]);
    Route::post('/send-message/{trip_id}', [ChatController::class, "store"]);

    //route activate coupon
    Route::post('/activate-coupon', [CouponController::class, "activateCoupon"]);

    //my balance
    Route::get('/my-balance', [AuthController::class, "myBalance"]);
    //add balance
    Route::post('/add-balance', [AuthController::class, "addBalance"]);

    Route::get('/Client-Trip-Date', [TripsPendingController::class, "Get_Client_Trip_Date"]);
    Route::get('/Get-Notification', [TripsPendingController::class, "Get_Notifications"]);
    Route::get('/Get-Notification', [TripsPendingController::class, "Get_Notifications"]);
    Route::post('/Trip-Date-Cancel', [TripController::class, "CancelTripDate"]);
    Route::post('/change-Password-Client', [AuthController::class, "changePasswordClient"]);

});

Route::Get('/About-privacy', [PrivacyController::class, "Get"]);

// Route::get('/Client-Trip-Date', [TripsPendingController::class, "Get_Client_Trip_Date"])->middleware('auth');
// Route::get('/Client-Notification', [TripsPendingController::class, "Client_Notifications"])->middleware('auth');
