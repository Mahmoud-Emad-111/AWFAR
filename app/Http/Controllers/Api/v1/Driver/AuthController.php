<?php

namespace App\Http\Controllers\Api\v1\Driver;

use App\Http\Resources\Api\v1\Driver\DriverBalanceResource;
use App\Http\Resources\Api\v1\Driver\DriverResource;
use App\Models\Driver;
use App\Models\DriverBalance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Requests\Api\v1\Driver\Auth\{
    AddDetails,
    ChangePassword,
    CheckCode,
    ForgetPassword,
    Login,
    Register,
    EditProfile,
    ResetPassword,
    UploadFile,
    verifyPhone};
use App\Http\Resources\Api\v1\SuccessResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\ResetCode;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\TripCompleted;
use App\Models\Trip;
use Illuminate\Support\Facades\{DB, Hash, Log, Validator};
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Register $request): SuccessResource|ErrorResource
    {
        try {
            DB::beginTransaction();
            $code = random_int(1111, 9999);
            $driver = Driver::create($request->merge([
                'pin_code'              => $code,
                'api_token'             => Str::random(60),
            ])->all());
            if ($driver) {
                $message = 'Welcome to ' . config('app.name') . ' Your code is: ' . $code;
                $to = $driver->phone;
                $driver_sms = new \GuzzleHttp\Client([
                    'base_uri' => "https://pwjlre.api.infobip.com",
                    'headers' => [
                        'Authorization' => "App b794e3ed18122c6bd9af6caa77764c2e-77960980-b3e1-4c46-b3ed-2608d701b5f1",
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ]
                ]);
                $response = $driver_sms->request('POST', '/sms/2/text/advanced', [
                    'json' => [
                        'messages' => [
                            [
                                'from' => config('app.name'),
                                'destinations' => [
                                    [
                                        'to' => $to,
                                    ],
                                ],
                                'text' => $message,
                            ],
                        ],
                    ],
                ]);
            }else{
                return (new ErrorResource(__('auth.register_failed')));
            }
                DB::commit();
                return (new SuccessResource([
                    'message'   => __('auth.register_success'),
                    'code'      => $driver->pin_code,
                ]))->withWrappData();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error('error in AuthController@register: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.register_failed')));
        }
    }

    public function Reset_Code(ResetCode $request){
        $driver=Driver::Where('phone',$request->phone)->first();
        $message = 'Welcome to ' . config('app.name') . ' Your code is: ' . $driver->pin_code;
        $to = $driver->phone;
        $driver_sms = new \GuzzleHttp\Client([
            'base_uri' => "https://pwjlre.api.infobip.com",
            'headers' => [
                'Authorization' => "App b794e3ed18122c6bd9af6caa77764c2e-77960980-b3e1-4c46-b3ed-2608d701b5f1",
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ]
        ]);
        $response = $driver_sms->request('POST', '/sms/2/text/advanced', [
            'json' => [
                'messages' => [
                    [
                        'from' => config('app.name'),
                        'destinations' => [
                            [
                                'to' => $to,
                            ],
                        ],
                        'text' => $message,
                    ],
                ],
            ],
        ]);

        $this->handelResponse('','The code has been sent.');
    }

    public function verifyPhone(verifyPhone $request): SuccessResource|ErrorResource
    {
        try {
            //when dont verify phone after now + 5 minutes
            if(Carbon::now() > Driver::wherePhone($request->phone)->first()->created_at->addMinutes(10)){
//                dd('here');
                $driver = Driver::wherePhone($request->phone)->first();
                if ($driver) {
                    $driver->update([
                        'pin_code' => null,
                    ]);
                    return (new ErrorResource(__('auth.verify_phone_failed_time', ['time' => 5])))->withWrappData();
                }
            }

            $driver = Driver::wherePhone($request->phone)->where('pin_code', $request->code)->first();
            if ($driver) {
                if ($driver->pin_code == $request->code) {
                    $driver->update([
                        'phone_verified_at' => now(),
                        'status'            => 'active',
                    ]);
                    return (new SuccessResource([
                        'message'   => __('auth.verify_phone_success'),
                        'code'      => $driver->pin_code,
                        'token'     => $driver->api_token,
                    ]))->withWrappData();
                }
                return (new ErrorResource(__('auth.verify_phone_failed')));
            }
            return (new ErrorResource(__('auth.verify_phone_failed')));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@verifyPhone: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.verify_phone_failed')));
        }
    }
    public function addDetails(AddDetails $request): SuccessResource|ErrorResource
    {
        try {
            $driver = Driver::find(auth('driver')->id());
            if ($driver) {
                $driver->update($request->safe()->merge([
                    'password' => Hash::make($request->password),
                    'car_plate_number'=>$request->car_number,
                    'car_model'=>$request->car_model,
                    'car_brand'=>$request->car_brand,
                    'car_color'=>$request->car_color,

                ])->all());
                return (new SuccessResource([
                    'message'   => __('auth.add_details_success'),
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.add_details_failed')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@addDetails: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.add_details_failed')));
        }
    }

    public function login(Login $request)
    {
        try {
            $driver = Driver::wherePhone($request->phone)->first();
            if ($driver) {
                if (Hash::check($request->password, $driver->password)) {
                    $driver->update([
                        'api_token' => Str::random(60),
                    ]);
                    DB::commit();
                    return (new SuccessResource([
                        'message'   => __('auth.login_success'),
                        'token'     => $driver->api_token,
                        'status'=>$driver->status=='active'?true:false,
                    ]))->withWrappData();
                }
                return (new ErrorResource(__('auth.login_failed')));
            }
            return (new ErrorResource(__('auth.login_failed')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error('error in AuthController@login: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.login_failed')));
        }
    }

    public function forgotPassword(ForgetPassword $request): SuccessResource|ErrorResource
    {
        try {
            $driver = Driver::wherePhone($request->phone)->first();
            if ($driver) {
                $code = random_int(1111, 9999);
                $driver->update([
                    'pin_code' => $code,
                ]);
                $message = 'Welcome to ' . config('app.name') . ' Your code is: ' . $code;
                $to = $driver->phone;
                $driver_sms = new \GuzzleHttp\Client([
                    'base_uri' => "https://pwjlre.api.infobip.com",
                    'headers' => [
                        'Authorization' => "App b794e3ed18122c6bd9af6caa77764c2e-77960980-b3e1-4c46-b3ed-2608d701b5f1",
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ]
                ]);
                $response = $driver_sms->request('POST', '/sms/2/text/advanced', [
                    'json' => [
                        'messages' => [
                            [
                                'from' => config('app.name'),
                                'destinations' => [
                                    [
                                        'to' => $to,
                                    ],
                                ],
                                'text' => $message,
                            ],
                        ],
                    ],
                ]);
                return (new SuccessResource([
                    'message'   => __('auth.forgot_password_success'),
                    'code'      => $driver->pin_code,
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.forgot_password_failed')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@forgotPassword: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.forgot_password_failed')));
        }
    }

    public function checkCode(checkCode $request): SuccessResource|ErrorResource
    {
       try{
           DB::beginTransaction();
              $driver = Driver::wherePhone($request->phone)->where('pin_code', $request->code)->first();
                if ($driver) {
                    if ($driver->pin_code == $request->code) {
                        $driver->update([
                            'pin_code' => null,
                        ]);
                        DB::commit();
                        return (new SuccessResource([
                            'message'   => __('auth.check_code_success'),
                        ]))->withWrappData();
                    }
                    return (new ErrorResource(__('auth.check_code_failed')));
                }
                return (new ErrorResource(__('auth.check_code_failed')));
            } catch (\Exception $e) {
                DB::rollBack();
                Log::channel('website')->error('error in AuthController@checkCode: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
                return (new ErrorResource(__('auth.check_code_failed')));
            }
       }

   public function resetPassword(ResetPassword $request): SuccessResource|ErrorResource
   {
       try {
           $driver = Driver::wherePhone($request->phone)->first();
           if ($driver && $driver->pin_code == null) {
               $driver->update([
                   'password' => Hash::make($request->new_password),
                   'pin_code' =>  random_int(1111, 9999),
               ]);
               return (new SuccessResource([
                   'message'   => __('auth.reset_password_success'),
               ]))->withWrappData();
           }
           return (new ErrorResource(__('auth.reset_password_failed')));
       } catch (\Exception $e) {
           Log::channel('website')->error('error in AuthController@resetPassword: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
           return (new ErrorResource(__('auth.reset_password_failed')));
       }
   }

    public function changePassword(ChangePassword $request): SuccessResource|ErrorResource
    {
        try {
            $driver = auth('driver')->user();
            if ($driver && Hash::check($request->old_password, $driver->password)) {
                $driver->update([
                    'password' => Hash::make($request->new_password),
                ]);
                return (new SuccessResource([
                    'message'   => __('auth.change_password_success'),
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.check_email')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@changePassword: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.change_password_failed')));
        }
    }

    protected function uploadFiles(UploadFile $request): SuccessResource|ErrorResource
    {
        try {
            $driver = Driver::find(auth('driver')->id());
            if ($driver) {
                $driver->update($request->safe()->all());

                $media = $driver->media()->whereIn('name', ['image', 'id_front', 'id_back', 'license_front', 'license_back', 'car_license_front', 'car_license_back', 'criminal_record', 'car_front', 'car_back', 'car_brand'])->get();

                if($media->count() > 0){
                    foreach ($media as $item) {
                        $item->delete();
                    }
                }

                if($request->has('image')){
                    saveMedia($request , $driver);
                }else{
                    $driver->image             = $driver->getOriginal('image');
                    $driver->id_front          = $driver->getOriginal('id_front');
                    $driver->id_back           = $driver->getOriginal('id_back');
                    $driver->license_front     = $driver->getOriginal('license_front');
                    $driver->license_back      = $driver->getOriginal('license_back');
                    $driver->car_license_front = $driver->getOriginal('car_license_front');
                    $driver->car_license_back  = $driver->getOriginal('car_license_back');
                    $driver->criminal_record   = $driver->getOriginal('criminal_record');
                    $driver->car_front         = $driver->getOriginal('car_front');
                    $driver->car_back          = $driver->getOriginal('car_back');
                    $driver->car_brand         = $driver->getOriginal('car_brand');
                }

                return (new SuccessResource([
                    'message'   => __('auth.upload_files_success'),
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.upload_files_failed')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@uploadFiles: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.upload_files_failed')));
        }
    }
    public function profile(Request $request): SuccessResource
    {
        try{
            DB::beginTransaction();

            $driver = Driver::find(auth('driver')->id());
             $rates= $driver->rates;
             $avrage=0;


             foreach ($rates as  $rate) {
                 $avrage=$avrage+$rate->rate;
             }

         $avg_rate=$avrage==0 ? null : round($avrage/count($rates));

            if(!$driver){
                return (new ErrorResource(__('messages.driver_not_found')));
            }

            if ($driver) {
                DB::commit();
                return SuccessResource::make([
                    'message'   => __('auth.this_is_your_profile'),
                    'data'      => (new DriverResource($driver))->toArray($request),
                    'status'=>$driver->status=='active'?true:false,
                    'rate'=>$avg_rate
                ])->withWrappData();
            }
            return (new ErrorResource(__('messages.driver_not_found')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error('error in AuthController@profile: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.profile_failed')));
        }

    }

    public function updateProfile(EditProfile $request): SuccessResource|ErrorResource
    {
        try {
            DB::beginTransaction();
            $driver = Driver::find(auth('driver')->id());
            if ($driver) {
                $driver->update($request->safe()->all());

                //delete old media
                $media = $driver->media()->whereIn('name', ['image_car', 'image_license', 'image_identity'])->get();

                if($media->count() > 0){
                    foreach ($media as $item) {
                        $item->delete();
                    }
                }

                if($request->has('image_car')){
                    saveMedia($request , $driver);
                }else{
                    $driver->image_car         = $driver->getOriginal('image_car');
                    $driver->image_license     = $driver->getOriginal('image_license');
                    $driver->image_identity    = $driver->getOriginal('image_identity');
                }

                DB::commit();
                return (new SuccessResource([
                    'message'   => __('auth.update_profile_success'),
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.update_profile_failed')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@updateProfile: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.update_profile_failed')));
        }
    }

    public function logout(Request $request): SuccessResource
    {
        $driver = auth('driver')->user();
        $driver->update([
            'api_token' => null,
        ]);

        return (new SuccessResource(__('auth.logout_success')));
    }

    public function deleteAccount(Request $request): SuccessResource|ErrorResource
    {
        $driver = auth('driver')->user();
        if ($driver) {
            $driver->delete();
            return (new SuccessResource([
                'message'   => __('auth.delete_account_success'),
            ]))->withWrappData();
        }
        return (new ErrorResource(__('auth.delete_account_failed')));
    }

    public function getNotifications(Request $request): SuccessResource|ErrorResource
    {
        try {
            $driver = auth('driver')->user();
            if ($driver) {
                return (new SuccessResource([
                    'message'   => __('auth.get_notifications_success'),
                    'data'      => $driver->notifications,
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.get_notifications_failed')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@getNotifications: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.get_notifications_failed')));
        }
    }

    public function myBalance(Request $request): SuccessResource|ErrorResource
    {
        try {
            $driver_balance = DriverBalance::where('driver_id', auth('driver')->id())->first();
            if ($driver_balance) {
                return (new SuccessResource([
                    'balance'    => new DriverBalanceResource($driver_balance),
                ]))->withWrappData();
            }else{
                return (new ErrorResource(__('messages.this_driver_has_no_balance')));
            }
            return (new ErrorResource(__('messages.this_driver_has_no_balance')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@myBalance: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('messages.this_driver_has_no_balance')));
        }
    }

    public function addBalance(Request $request): SuccessResource|ErrorResource
    {
        try {
            $driver = auth('driver')->user();
            if ($driver) {
                $driver_balance = DriverBalance::where('driver_id', $driver->id)->first();
                if ($driver_balance) {
                    $driver_balance->update([
                        'balance' => $driver_balance->balance + $request->balance,
                    ]);
                    return (new SuccessResource([
                        'message'   => __('messages.successfully_add_balance_for_this_driver'),
                    ]))->withWrappData();
                }
                else{
                    $driver_balance = DriverBalance::create([
                        'driver_id' => $driver->id,
                        'balance'   => $request->balance,
                    ]);
                    if ($driver_balance) {
                        return (new SuccessResource([
                            'message'   => __('messages.successfully_add_balance_for_this_driver'),
                        ]))->withWrappData();
                }
                return (new ErrorResource(__('messages.this_driver_has_no_balance')));
                }
            }
            return (new ErrorResource(__('messages.this_driver_has_no_balance')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@addBalance: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('messages.this_driver_has_no_balance')));
        }
    }

    public function Report(Request $request){
        $driver=auth()->user()->id;

        $data= Trip::whereBetween('start_at',[$request->from,$request->to])->Where('status','completed')->Where('driver_id',$driver)->get();
        $AllTrip=Trip::Where('driver_id',$driver)->count();

        return response()->json([
           'TripCompleted'=>TripCompleted::collection($data)->resolve(),
           'Percentage_completed_trips'=>count($data)==0 ? 0 : (count($data)/$AllTrip)*100 . '%' ,
       ]);

    }

    #################### Change User Password ##########################

    public function changePasswordDriver(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['error' => 'Current password is incorrect.'], 401);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();
        return response()->json(['message' => 'Password changed successfully.'], 200);
    }

}
