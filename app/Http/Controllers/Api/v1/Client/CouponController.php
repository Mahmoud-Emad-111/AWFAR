<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function activateCoupon(Request $request)
    {
        $request->validate([
            'coupon' => 'required|string',
        ]);

        $coupon = Coupon::where('code', $request->coupon)->first();

        if (!$coupon) {
            return response()->json(['message' => __('messages.coupon_not_found')], 404);
        }

        if ($coupon->status == false) {
            return response()->json(['message' => __('messages.coupon_not_active')], 400);
        }

        if ($coupon->end_date < now()) {
            return response()->json(['message' => __('messages.coupon_expired')], 400);
        }

        return response()->json(['message' => __('messages.coupon_activated_successfully')], 200);
    }
}
