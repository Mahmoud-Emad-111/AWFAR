<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Admin\{AuthController,
    ClientController,
    CompanyController,
    CountryController,
    CouponController,
    DashboardController,
    DriverController,
    InvoiceController,
    NotificationController,
    RateController,
    ReportController,
    TripController,
    TypeTripController,
    UserController,
    RoleController,
    SettingController,
    SliderController,
    PrivacyPolicyController,
    TermsConditionController,
    AboutController,
    ContactController,
    PostController,
    StateController,
    CategoryController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes(['except' => 'register']);

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () { //...
        Route::prefix('admin')->as('admin.')->group(function () {
            Route::get('login-show', [AuthController::class, 'login'])->name('login');
            Route::post('login', [AuthController::class, 'doLogin'])->name('do.login');

            Route::group(['middleware' => ['auth:web']], function () {

                Route::get('/', [DashboardController::class, 'index'])->name('home');
                Route::get('/profile', [AuthController::class, 'profile'])->name('profile.edit');
                Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
                Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

                //category
                Route::group(['middleware' => ['can:categories']], function () {
                    Route::resource('/categories', CategoryController::class);
                });

                //post
                // Route::group(['middleware' => ['can:posts']], function () {
                    Route::resource('/posts', PostController::class);
                // });

                //Route User
                Route::group(['middleware' => ['can:users']], function () {
                    Route::resource('/users', UserController::class);
                });

                //Route Roles
                Route::group(['middleware' => ['can:roles']], function () {
                    Route::resource('/roles', RoleController::class);
                });

                //Route Contacts
                Route::group(['middleware' => ['can:contacts']], function () {
                    Route::get('/contacts', [ContactController::class , 'index'])->name('contacts.index');
                    Route::get('/contacts/{id}', [ContactController::class , 'show'])->name('contacts.show');
                    Route::delete('/contacts/{id}', [ContactController::class , 'destroy'])->name('contacts.destroy');
                });
                //Route Settings
                Route::group(['middleware' => ['can:settings']], function () {
                    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
                    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
                });
                //Route Country
                Route::group(['middleware' => ['can:countries']], function () {
                    Route::resource('/countries', CountryController::class);
                });

                //Route State
                Route::group(['middleware' => ['can:states']], function () {
                    Route::resource('/states', StateController::class);
                });

                //Route City
                Route::group(['middleware' => ['can:cities']], function () {
                    Route::resource('/cities', CityController::class);
                });

                //Route abouts
                Route::group(['middleware' => ['can:abouts']], function () {
                    Route::get('/abouts', [AboutController::class, 'edit'])->name('abouts.edit');
                    Route::put('/abouts', [AboutController::class, 'update'])->name('abouts.update');
                });
                //Route privacy_polices
                Route::group(['middleware' => ['can:privacy_polices']], function () {
                    Route::get('/privacy_polices', [PrivacyPolicyController::class, 'edit'])->name('privacy_polices.edit');
                    Route::put('/privacy_polices', [PrivacyPolicyController::class, 'update'])->name('privacy_polices.update');
                });
                //Route terms_conditions
                Route::group(['middleware' => ['can:terms_conditions']], function () {
                    Route::get('/terms_conditions', [TermsConditionController::class, 'edit'])->name('terms_conditions.edit');
                    Route::put('/terms_conditions', [TermsConditionController::class, 'update'])->name('terms_conditions.update');
                });

                //Route slider
                Route::group(['middleware' => ['can:sliders']], function () {
                    Route::resource('/sliders', SliderController::class);
                });

                //Route companies
                Route::group(['middleware' => ['can:companies']], function () {
                    Route::resource('/companies', CompanyController::class);
                    Route::get('/companies/change-password/{id}', [CompanyController::class, 'changePassword'])->name('companies.change_password');
                    Route::put('/companies/update-password/{id}', [CompanyController::class, 'updatePassword'])->name('companies.update_password');
                });

                //Route Services
                Route::group(['middleware' => ['can:services']], function () {
                    Route::resource('/services', ServiceController::class);
                });

                //Route Order
                Route::group(['middleware' => ['can:orders']], function () {
                    Route::resource('/orders', OrderController::class);
                });

                //Route Driver
                Route::group(['middleware' => ['can:drivers']], function () {
                    Route::resource('/drivers', DriverController::class);
                });
                Route::post('/UpdateDriver/{id}',[DriverController::class,'update'])->name('driver.update');
                //Route Client
                Route::group(['middleware' => ['can:clients']], function () {
                    Route::resource('/clients', ClientController::class);
                });

                //Route TypeTrip
                Route::group(['middleware' => ['can:type_trips']], function () {
                    Route::resource('/type_trips', TypeTripController::class);
                });

                //Route Trip
                Route::group(['middleware' => ['can:trips']], function () {
                    Route::resource('/trips', TripController::class);
                });

                //Route Rate
                Route::group(['middleware' => ['can:rates']], function () {
                    Route::resource('/rates', RateController::class)->only(['index', 'show' , 'destroy']);
                    Route::get('/client_rate', [RateController::class, 'clientRate'])->name('client_rate');
                });
                //Route Invoice
                Route::group(['middleware' => ['can:invoices']], function () {
                    Route::resource('/invoices', InvoiceController::class);
                });

                //Route coupon
                Route::group(['middleware' => ['can:coupons']], function () {
                    Route::resource('/coupons', CouponController::class);
                });

                //Route Notification
                Route::group(['middleware' => ['can:notifications']], function () {
                    Route::resource('/notifications', NotificationController::class);
                });

                //Route Report
                Route::group(['middleware' => ['can:reports']], function () {
                    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
                });
            });
        });
    }
);
