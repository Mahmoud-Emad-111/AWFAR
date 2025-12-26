<?php

use App\Http\Controllers\Api\v1\Driver\AuthController;
// use App\Http\Controllers\Api\v1\Driver\ChatController;
use App\Http\Controllers\Api\v1\Driver\TripController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\RateDriverController;
use App\Http\Controllers\TripsPendingController;
use Illuminate\Support\Facades\Route;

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

Route::group(['middleware' => 'auth:driver'], function () {

    //add details
    Route::post('/add-details', [AuthController::class, "addDetails"]);
    //Route Profile
    Route::get('/profile',[AuthController::class, "profile"]);
    Route::post('/profile', [AuthController::class, "updateProfile"]);
    //Route Upload Files
    Route::post('/upload-files', [AuthController::class, "uploadFiles"]);
    //Route Logout
    Route::post('/logout', [AuthController::class, "logout"]);
    //change password
    Route::post('/change-password', [AuthController::class, "changePassword"]);
    //delete account
    Route::delete('/delete-account', [AuthController::class, "deleteAccount"]);
    //Route Get Notifications
    Route::get('/notifications', [AuthController::class, "getNotifications"]);
    //route read notification
    Route::post('/read-notification/{notification_id}', [AuthController::class, "readNotification"]);
    //Route Get Rates
    Route::get('/rates', [AuthController::class, "getRates"]);
    //Route Get Rate
    Route::get('/rate/{rate_id}', [AuthController::class, "getRate"]);
    //Route Get Trips
    Route::get('/trips', [TripController::class, "getTrips"]);
    //Route Accept Trip
    Route::post('/accept-trip/{trip_id}', [TripController::class, "acceptTrip"]);
    //Route Reject Trip
    Route::post('/reject-trip/{trip_id}', [TripController::class, "rejectTrip"]);
    //Route Rate Trip And Client
    Route::post('/rate-trip/{trip_id}/{client_id}', [TripController::class, "rateTrip"]);
    //Route Get my Trips
    Route::get('/my-trips', [TripController::class, "getMyTrips"]);
    //Route Get Trip
    Route::get('/trip/{trip_id}', [TripController::class, "getTrip"]);
    //chat with client
    // Route::get('/get-message/{trip_id}/{client_id}', [ChatController::class, "index"]);
    // //send message
    // Route::post('/send-message/{trip_id}', [ChatController::class, "store"]);
    // //update status for trip
    // Route::put('/update-status/{trip_id}', [TripController::class, "updateStatus"]);

    // //my balance
    Route::get('/my-balance', [AuthController::class, "myBalance"]);
    //add balance
    Route::post('/add-balance', [AuthController::class, "addBalance"]);
    //add charge in end of trip
    Route::post('/add-charge/{trip_id}', [TripController::class, "addCharge"]);

    Route::get('/Get-Notification', [TripsPendingController::class, "Get_Notifications"]);
        //add charge in end of trip

        Route::post('/Get-Report', [AuthController::class, "Report"]);
        Route::post('/change-Password-Driver', [AuthController::class, "changePasswordDriver"]);

    });

    Route::post('/Store-Driver-Trip', [TripsPendingController::class, "Store"]);
    Route::post('/SendDriver', [TripsPendingController::class, "Send_to_the_nearest_driver"]);
    Route::post('/TripRejected', [TripsPendingController::class, "TripRejected"]);
    Route::post('/TripAccept', [TripsPendingController::class, "Accept"]);
    Route::post('/ChangeStatusDriver', [TripsPendingController::class, "ChangeStatusDriver"]);

    #########################  Chxat  #####################
    Route::post('/sent-message', [ChatController::class, "Store"]);
    Route::post('/Get-Messages', [ChatController::class, "Get"]);
    Route::post('/Delete-Message', [ChatController::class, "Delete"]);
    Route::post('/Clear-Chat', [ChatController::class, "Clear_Chat"]);

    Route::get('/Driver-Trip-Date', [TripsPendingController::class, "Get_Driver_Trip_Date"])->middleware('auth');

    Route::post('/test', [PushNotificationController::class, "sendNotification"]);
    Route::post('/GetRate', [RateDriverController::class, "GetRate"]);

    Route::get('/About-privacy', [PrivacyController::class, "Get"]);
