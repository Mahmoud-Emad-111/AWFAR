<?php

namespace App\Http\Controllers\Admin;

use App\Bll\Lang;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Trip\StoreRequestTrip;
use App\Http\Requests\Admin\Trip\UpdateRequestTrip;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\TypeTrip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trips      = Trip::get();
        $lang_id    = Lang::getSelectedLangId();
        
        return view('admin.trips.index', compact('trips', 'lang_id'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients    = Client::get();
        $drivers    = Driver::get();
        $typeTrips  = TypeTrip::get();
        $lang_id    = Lang::getSelectedLangId();

        return view('admin.trips.create', compact('clients', 'drivers', 'typeTrips', 'lang_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequestTrip $request)
    {
        try{
            DB::beginTransaction();

            Trip::create([
                'client_id'     => auth()->guard('api')->user()->id,
                'driver_id'     => $request->driver_id,
                'type_trip_id'  => $request->type_trip_id,
                'from'          => $request->from,
                'to'            => $request->to,
                'start_at'      => $request->start_at,
                'end_at'        => $request->end_at,
                'status'        => 'pending',
                'price'         => $request->price,
            ]);

            DB::commit();
            session()->flash('success', __('messages.trip_created_successfully'));
            return redirect()->route('admin.trips.index');
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::channel('admin')->error('TripController@store Error: ' . $ex->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->route('admin.trips.index');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            DB::beginTransaction();

            $trip = Trip::find($id);

            if(!$trip){
                session()->flash('error', __('messages.trip_not_found'));
                return redirect()->route('admin.trips.index');
            }

            $lang_id = Lang::getSelectedLangId();

            DB::commit();
            return view('admin.trips.show', compact('trip', 'lang_id'));
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::channel('admin')->error('TripController@show Error: ' . $ex->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->route('admin.trips.index');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try{
            DB::beginTransaction();

            $trip = Trip::find($id);

            if(!$trip){
                session()->flash('error', __('messages.trip_not_found'));
                return redirect()->route('admin.trips.index');
            }

            $clients    = Client::get();
            $drivers    = Driver::get();
            $typeTrips  = TypeTrip::get();

            DB::commit();
            return view('admin.trips.edit', compact('trip', 'clients', 'drivers', 'typeTrips'));
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::channel('admin')->error('TripController@edit Error: ' . $ex->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->route('admin.trips.index');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequestTrip $request, string $id)
    {
        try{
            DB::beginTransaction();

            $trip = Trip::find($id);

            if(!$trip){
                session()->flash('error', __('messages.trip_not_found'));
                return redirect()->route('admin.trips.index');
            }

            $trip->update($request->safe()->all());

            DB::commit();
            session()->flash('success', __('messages.trip_updated_successfully'));
            return redirect()->route('admin.trips.index');
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::channel('admin')->error('TripController@update Error: ' . $ex->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->route('admin.trips.index');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            DB::beginTransaction();

            $trip = Trip::find($id);

            if(!$trip){
                session()->flash('error', __('messages.trip_not_found'));
                return redirect()->route('admin.trips.index');
            }

            $trip->delete();

            DB::commit();
            session()->flash('success', __('messages.trip_deleted_successfully'));
            return redirect()->route('admin.trips.index');
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::channel('admin')->error('TripController@destroy Error: ' . $ex->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->route('admin.trips.index');
        }
    }
}
