<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Client\StoreRequestClient;
use App\Http\Requests\Admin\Client\UpdateRequestClient;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::get();

        return view('admin.clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequestClient $request)
    {
        try{
            DB::beginTransaction();

            $client = Client::create($request->safe()->all());

            if(count($request->files) > 0){
                saveMedia($request, $client);
            }

            DB::commit();
            session()->flash('success', __('messages.client_created_successfully'));
            return redirect()->route('admin.clients.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in ClientController@store: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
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

            $client = Client::find($id);

            if(!$client){
                session()->flash('error', __('messages.client_not_found'));
                return redirect()->route('admin.clients.index');
            }

            DB::commit();
            return view('admin.clients.show', compact('client'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in ClientController@show: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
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

            $client = Client::find($id);

            if(!$client){
                session()->flash('error', __('messages.client_not_found'));
                return redirect()->route('admin.clients.index');
            }

            DB::commit();
            return view('admin.clients.edit', compact('client'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in ClientController@edit: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequestClient $request, string $id)
    {
        try{
            DB::beginTransaction();

            $client = Client::find($id);

            if(!$client){
                session()->flash('error', __('messages.client_not_found'));
                return redirect()->route('admin.clients.index');
            }

            $client->update($request->safe()->all());

            if(count($request->files) > 0){
                saveMedia($request , $client);
            }

            DB::commit();
            session()->flash('success', __('messages.client_updated_successfully'));
            return redirect()->route('admin.clients.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in ClientController@update: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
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

            $client = Client::find($id);

            if(!$client){
                session()->flash('error', __('messages.client_not_found'));
                return redirect()->route('admin.clients.index');
            }

            $client->delete();

            DB::commit();
            session()->flash('success', __('messages.client_deleted_successfully'));
            return redirect()->route('admin.clients.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in ClientController@destroy: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }
}
