<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Notification\StoreNotificationRequest;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Notification;
use App\Traits\NotificationTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    use NotificationTrait;
    public function index()
    {
        $notifications = Notification::get();

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::get();
        $drivers = Driver::get();

        return view('admin.notifications.create', compact('clients', 'drivers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNotificationRequest $request)
    {
        if ($request->client_id!=null) {
            $client=Client::find($request->client_id);
            $notification = Notification::create($request->all());
            $this->SentNotification($client->device_id,$request->title,$request->body);
            return redirect('/admin/notifications')->with('success', __('تم ارسال الاشعار بنجاح'));

        }else{
            $driver=Driver::find($request->driver_id);
            $notification = Notification::create($request->all());
            $this->SentNotification($driver->device_id,$request->title,$request->body);
            return redirect('/admin/notifications')->with('success', __('تم ارسال الاشعار بنجاح'));

        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        Notification::find($id)->delete();
        return redirect('/admin/notifications');

    }
}
