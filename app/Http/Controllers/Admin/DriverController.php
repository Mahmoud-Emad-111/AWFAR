<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Driver\StoreRequestDriver;
use App\Http\Requests\Admin\Driver\UpdateRequestDriver;
use App\Models\Driver;
use App\Traits\NotificationTrait;
use Google\Service\AIPlatformNotebooks\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DriverController extends Controller
{
    use NotificationTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $drivers = Driver::get();

        return view('admin.drivers.index', compact('drivers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.drivers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequestDriver $request)
    {
        try {
            DB::beginTransaction();

            $driver = Driver::create($request->safe()->all());

            if (count($request->files) > 0) {
                saveMedia($request, $driver);
            }

            DB::commit();
            session()->flash('success', __('messages.driver_created_successfully'));
            return redirect()->route('admin.drivers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            Log::channel('admin')->error('error in DriverController@store: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            DB::beginTransaction();

            $driver = Driver::find($id);

            if (!$driver) {
                session()->flash('error', __('messages.driver_not_found'));
                return redirect()->route('admin.drivers.index');
            }

            DB::commit();
            return view('admin.drivers.show', compact('driver'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error('error in DriverController@show: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return redirect()->back();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            DB::beginTransaction();

            $driver = Driver::find($id);

            if (!$driver) {
                session()->flash('error', __('messages.driver_not_found'));
                return redirect()->route('admin.drivers.index');
            }

            DB::commit();
            return view('admin.drivers.edit', compact('driver'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error('error in DriverController@edit: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return redirect()->back();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequestDriver $request, string $id)
    {
        try {
            DB::beginTransaction();

            $driver = Driver::find($id);

            if (!$driver) {
                session()->flash('error', __('messages.driver_not_found'));
                return redirect()->route('admin.drivers.index');
            }
            $status=$driver->status;
            $new_status=$request->is_active==1?'active':'inactive';

            if ($new_status!=$status) {
                $this->SentNotification($driver->device_id,'Your status has been changed to',$new_status);
            }

            $driver->update([
                'email'=>$request->email,
                'phone'=>$request->phone,
                'national_id'=>$request->national_id,
                'identity_number'=>$request->identity_number,
                'address'=>$request->address,
                'driving_license'=>$request->driving_license,
                'car_license'=>$request->car_license,
                'car_model'=>$request->car_model,
                'car_color'=>$request->car_color,
                'car_plate_number'=>$request->car_plate_number,
                'car_brand'=>$request->car_brand,
                'status'=>$new_status,
            ]);
            $driver->save();

            if (count($request->files) > 0) {
                saveMedia($request, $driver);
            }

            DB::commit();
            session()->flash('success', __('messages.driver_updated_successfully'));
            return redirect()->route('admin.drivers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error('error in DriverController@update: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return redirect()->back();
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $driver = Driver::find($id);

            if (!$driver) {
                session()->flash('error', __('messages.driver_not_found'));
                return redirect()->route('admin.drivers.index');
            }

            $driver->delete();
            $driver->media()->delete();

            DB::commit();
            session()->flash('error', __('messages.driver_deleted_successfully'));
            return redirect()->route('admin.drivers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error('error in DriverController@destroy: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return redirect()->back();
        }
    }
}
