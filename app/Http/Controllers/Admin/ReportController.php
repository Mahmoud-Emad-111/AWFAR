<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Trip;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        //total clients
        $total_clients = Client::count();
        //total drivers
        $total_drivers = Driver::count();
        //total trips
        $total_trips = Trip::count();
        //today_trips
        $today_trips = Trip::whereDate('created_at', today())->count();
        //week_trips
        $week_trips = Trip::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        //month_trips
        $month_trips = Trip::whereMonth('created_at', now()->month)->count();
        //todays_drivers
        $todays_drivers = Driver::whereDate('created_at', today())->count();
        //drivers_week_ago
        $drivers_week_ago = Driver::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        //drivers_month_ago
        $drivers_month_ago = Driver::whereMonth('created_at', now()->month)->count();
        //drivers_year_ago
        $drivers_year_ago = Driver::whereYear('created_at', now()->year)->count();
        //todays_cients
        $todays_clients = Client::whereDate('created_at', today())->count();
        //clients_week_ago
        $clients_week_ago = Client::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        //clients_month_ago
        $clients_month_ago = Client::whereMonth('created_at', now()->month)->count();
        //clients_year_ago
        $clients_year_ago = Client::whereYear('created_at', now()->year)->count();


        return view('admin.reports.index', compact('total_clients', 'total_drivers', 'total_trips'
        , 'today_trips', 'week_trips', 'month_trips'
        , 'todays_drivers', 'drivers_week_ago', 'drivers_month_ago', 'drivers_year_ago'
        , 'todays_clients', 'clients_week_ago', 'clients_month_ago', 'clients_year_ago'));
    }
}
