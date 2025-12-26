<?php

namespace App\Http\Controllers\Admin;

use App\Bll\Lang;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TypeTrip\StoreRequestTypeTrip;
use App\Http\Requests\Admin\TypeTrip\UpdateRequestTypeTrip;
use App\Models\Language;
use App\Models\TypeTrip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TypeTripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $type_trips         = TypeTrip::get();
        $lang_id            = Lang::getSelectedLangId();

        return view('admin.type_trip.index', compact('type_trips', 'lang_id'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.type_trip.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequestTypeTrip $request)
    {
        try{
            DB::beginTransaction();

            $type_trip =  TypeTrip::create($request->safe()->all());

            if(count($request->files) > 0){
                saveMedia($request , $type_trip);
            }

            $type_trip->data()->create([
                'name'          => $request->name,
                'description'   => $request->description,
                'lang_id'       => Lang::getSelectedLangId()
            ]);

            DB::commit();
            session()->flash('success', __('messages.type_trip_created_successfully'));
            return redirect()->route('admin.type_trips.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('TypeTripController@store Error: ' . $e->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            DB::beginTransaction();

            $type_trip = TypeTrip::find($id);

            if(!$type_trip){
                session()->flash('error', __('messages.type_trip_not_found'));
                return redirect()->back();
            }

            $lang_id = Lang::getSelectedLangId();

            DB::commit();
            return view('admin.type_trip.show', compact('type_trip', 'lang_id'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('TypeTripController@show Error: ' . $e->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try{
            DB::beginTransaction();

            $type_trip = TypeTrip::find($id);

            if(!$type_trip){
                session()->flash('error', __('messages.type_trip_not_found'));
                return redirect()->back();
            }

            $lang_id    = Lang::getSelectedLangId();
            $languages  = Language::get();

            DB::commit();
            return view('admin.type_trip.edit', compact('type_trip', 'lang_id', 'languages'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('TypeTripController@edit Error: ' . $e->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequestTypeTrip $request, string $id)
    {
        try{
            DB::beginTransaction();

            $type_trip = TypeTrip::find($id);

            if(!$type_trip){
                session()->flash('error', __('messages.type_trip_not_found'));
                return redirect()->back();
            }

            $type_trip->update($request->safe()->all());

            if(count($request->files) > 0){
                saveMedia($request , $type_trip);
            }

            $type_trip->data()->updateOrCreate([
                'lang_id' => $request->lang_id ?? Lang::getSelectedLangId()
            ],[
                'name'          => $request->name,
                'description'   => $request->description,
            ]);

            DB::commit();
            session()->flash('success', __('messages.type_trip_updated_successfully'));
            return redirect()->route('admin.type_trips.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('TypeTripController@update Error: ' . $e->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            DB::beginTransaction();

            $type_trip = TypeTrip::find($id);

            if(!$type_trip){
                session()->flash('error', __('messages.type_trip_not_found'));
                return redirect()->back();
            }

            $type_trip->delete();

            DB::commit();
            session()->flash('success', __('messages.type_trip_deleted_successfully'));
            return redirect()->route('admin.type_trips.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('TypeTripController@destroy Error: ' . $e->getMessage());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }
}
