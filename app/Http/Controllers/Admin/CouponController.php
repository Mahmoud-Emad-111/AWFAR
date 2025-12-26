<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Coupon\StoreCouponRequest;
use App\Http\Requests\Admin\Coupon\UpdateCouponRequest;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coupons = Coupon::get();

        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.coupons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCouponRequest $request)
    {
        try{
            DB::beginTransaction();
            $coupon = Coupon::create($request->safe()->all());

            DB::commit();
            session()->flash('success', __('messages.coupon_created_successfully'));
            return redirect()->route('admin.coupons.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in CouponController@store: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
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
            $coupon = Coupon::find($id);

            if(!$coupon){
                session()->flash('error', __('messages.coupon_not_found'));
                return redirect()->route('admin.coupons.index');
            }

            DB::commit();

            return view('admin.coupons.show', compact('coupon'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in CouponController@show: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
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
            $coupon = Coupon::find($id);

            if(!$coupon){
                session()->flash('error', __('messages.coupon_not_found'));
                return redirect()->route('admin.coupons.index');
            }

            DB::commit();

            return view('admin.coupons.edit', compact('coupon'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in CouponController@edit: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCouponRequest $request, string $id)
    {
        try{
            DB::beginTransaction();
            $coupon = Coupon::find($id);

            if(!$coupon){
                session()->flash('error', __('messages.coupon_not_found'));
                return redirect()->route('admin.coupons.index');
            }

            $coupon->update($request->safe()->all());

            DB::commit();
            session()->flash('success', __('messages.coupon_updated_successfully'));
            return redirect()->route('admin.coupons.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in CouponController@update: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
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
            $coupon = Coupon::find($id);

            if(!$coupon){
                session()->flash('error', __('messages.coupon_not_found'));
                return redirect()->route('admin.coupons.index');
            }

            $coupon->delete();

            DB::commit();
            session()->flash('success', __('messages.coupon_deleted_successfully'));
            return redirect()->route('admin.coupons.index');
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('admin')->error('error in CouponController@destroy: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            session()->flash('error', __('messages.error'));
            return redirect()->back();
        }
    }
}
