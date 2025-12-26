<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Appointment,
    Category,
    Center,
    CertificateIntegrity,
    City,
    Client,
    Contact,
    Country,
    Order,
    Product,
    Quiz,
    Setting,
    Slider,
    State,
    StepSystem,
    Student,
    StudentSystem,
    Trip,
    User,
    Driver,
    Vendor};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web')->except('logout');
    }

    protected function index()
    {
        $setting                        = Setting::first();
        $users                          = User::get();
        $sliders                        = Slider::get();
        $countries                      = Country::get();
        $states                         = State::get();
        $cities                         = City::get();
        $contacts                       = Contact::get();
        $latest_registered_drivers      = Driver::latest()->take(5)->get();
        $latest_registered_passengers   = Client::latest()->take(5)->get();
        $total_drivers                  = Driver::count();
        $total_passengers               = Client::count();
        $today_trips                    = Trip::whereDate('created_at' , now())->count();
        $monthly_trips                  = Trip::whereMonth('created_at' , now())->count();
        $yearly_trips                   = Trip::whereYear('created_at' , now())->count();
        $total_trips                    = Trip::count();

        return view('admin.dashboard' , compact('setting' , 'users'  , 'sliders' , 'states' , 'contacts' , 'cities' , 'countries' , 'latest_registered_drivers' , 'latest_registered_passengers' , 'total_drivers' , 'total_passengers'
                    , 'today_trips' , 'monthly_trips' , 'yearly_trips' , 'total_trips'));


    }// end of index


}
