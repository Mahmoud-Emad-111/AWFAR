<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RateController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rates = Rate::get();

        return view('admin.rates.index', compact('rates'));
    }


    public function clientRate(){

        $rates = Rate::get();

        return view('admin.rates.client_rate', compact('rates'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        try{
            DB::beginTransaction();

            $rate = Rate::find($id);

            if(!$rate){
                session()->flash('error', __('messages.rate_not_found'));
                return redirect()->back()->with('error', 'Rate not found');
            }

            DB::commit();
            return view('admin.rates.show', compact('rate'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('Error in RateController@show: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    /**
     * Show the form for deleting a resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        try{
            DB::beginTransaction();

            $rate = Rate::find($id);

            if(!$rate){
                session()->flash('error', __('messages.rate_not_found'));
                return redirect()->back()->with('error', 'Rate not found');
            }

            $rate->delete();

            DB::commit();
            session()->flash('success', __('messages.rate_deleted_successfully'));
            return redirect()->route('admin.rates.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('Error in RateController@destroy: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
}
