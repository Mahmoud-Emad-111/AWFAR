<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Client\Auth\{AddDetails,
    ChangePassword,
    CheckCode,
    EditProfile,
    ForgetPassword,
    Login,
    Register,
    ResetPassword,
    verifyPhone};
use App\Http\Requests\Api\v1\Client\Card\StoreCardRequest;
use App\Http\Requests\ResetCodeClient;
use App\Http\Resources\Api\v1\Client\CardResource;
use App\Http\Resources\Api\v1\Client\ClientBalanceResource;
use App\Http\Resources\Api\v1\Client\ClientResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Client;
use App\Models\ClientBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash, Log, Validator};
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Register $request): SuccessResource|ErrorResource
    {
        try {
            DB::beginTransaction();
            $code = random_int(1111, 9999);
            $client = Client::create($request->merge([
                'pin_code'              => $code,
                'api_token'             => Str::random(60),
            ])->all());

            if ($client) {
                $message = 'Welcome to ' . config('app.name') . ' Your code is: ' . $code;
                $to = $client->phone;
                $client_sms = new \GuzzleHttp\Client([
                    'base_uri' => "https://pwjlre.api.infobip.com",
                    'headers' => [
                        'Authorization' => "App b794e3ed18122c6bd9af6caa77764c2e-77960980-b3e1-4c46-b3ed-2608d701b5f1",
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ]
                ]);
                $response = $client_sms->request('POST', '/sms/2/text/advanced', [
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
                DB::commit();
                return (new SuccessResource([
                    'message'   => __('auth.register_success'),
                    'code'      => $client->pin_code,
                ]))->withWrappData();
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@register: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            //return error message and status code 400
            return ErrorResource::make(__('auth.register_failed') , 400);
        }
    }

    public function Reset_Code(ResetCodeClient $request){
        $client=Client::Where('phone',$request->phone)->first();
        $message = 'Welcome to ' . config('app.name') . ' Your code is: ' . $client->pin_code;
        $to = $client->phone;
        $client_sms = new \GuzzleHttp\Client([
            'base_uri' => "https://pwjlre.api.infobip.com",
            'headers' => [
                'Authorization' => "App b794e3ed18122c6bd9af6caa77764c2e-77960980-b3e1-4c46-b3ed-2608d701b5f1",
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ]
        ]);
        $response = $client_sms->request('POST', '/sms/2/text/advanced', [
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

        return $this->handelResponse('','The code has been sent.');
    }


    public function verifyPhone(verifyPhone $request): SuccessResource|ErrorResource
    {
        try {
            $client = Client::wherePhone($request->phone)->where('pin_code', $request->code)->first();
            if ($client) {
                $client->update([
                    'phone_verified_at' => now(),
                    'is_active'         => true,
                  ]);
                  return (new SuccessResource([
                    'message'   => __('auth.verify_phone_success'),
                    'code'      => $client->pin_code,
                    'token'     => $client->api_token,
                ]))->withWrappData();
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
            $client = Client::find(auth('api')->id());
            if ($client) {
                $client->update($request->safe()->merge([
                    'password' => Hash::make($request->password),
                ])->all());
                return (new SuccessResource([
                    'message'   => __('auth.add_details_success'),
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.add_details_failed')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@addDetails: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.add_details_failed')));
        }
    }

    public function login(Login $request)
    {
        try {
            $client = Client::wherePhone($request->phone)->first();
            if ($client) {
                if (Hash::check($request->password, $client->password)) {
                    $client->update([
                        'api_token' => Str::random(60),
                    ]);
                    return (new SuccessResource([
                        'message'   => __('auth.login_success'),
                        'token'     => $client->api_token,
                    ]))->withWrappData();
                }
                return (new ErrorResource(__('auth.login_failed')));
            }
            return (new ErrorResource(__('auth.login_failed')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@login: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.login_failed')));
        }
    }

    public function forgotPassword(ForgetPassword $request): SuccessResource|ErrorResource
    {
        try {
            $client = Client::wherePhone($request->phone)->first();
            if ($client) {
                $code = random_int(1111, 9999);
                $client->update([
                    'pin_code' => $code,
                ]);
                $message = 'Welcome to ' . config('app.name') . ' Your code is: ' . $code;
                $to = $client->phone;
                $client_sms = new \GuzzleHttp\Client([
                    'base_uri' => "https://pwjlre.api.infobip.com",
                    'headers' => [
                        'Authorization' => "App b794e3ed18122c6bd9af6caa77764c2e-77960980-b3e1-4c46-b3ed-2608d701b5f1",
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ]
                ]);
                $response = $client_sms->request('POST', '/sms/2/text/advanced', [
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
                    'code'      => $client->pin_code,
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.forgot_password_failed')));
        } catch (\Exception $e) {
            Log::channel('website')->error('error in AuthController@forgotPassword: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.forgot_password_failed')));
        }
    }

    public function checkCode(CheckCode $request): SuccessResource|ErrorResource
    {
       try{
           DB::beginTransaction();
              $client = Client::wherePhone($request->phone)->where('pin_code', $request->code)->first();
                if ($client) {
                    if ($client->pin_code == $request->code) {
                        $client->update([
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
           $client = Client::wherePhone($request->phone)->first();
           if ($client && $client->pin_code == null) {
               $client->update([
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
            $client = auth('api')->user();
            if ($client && Hash::check($request->old_password, $client->password)) {
                $client->update([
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

    public function profile(Request $request)
    {
        try{
            DB::beginTransaction();
            $client = Client::find(auth('api')->user()->id);
            $rates= $client->rates;
            $avrage=0;


                foreach ($rates as  $rate) {
                    $avrage=$avrage+$rate->rate;
                }

            $avg_rate=$avrage==0 ? null : round($avrage/count($rates));

            if ($client) {
                return (new SuccessResource([
                    'message'   => __('auth.profile_success'),
                    'client'    => (new ClientResource($client))->toArray($request),
                    'rate'=>$avg_rate,

                ]))->withWrappData();
            }

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            Log::channel('website')->error('error in AuthController@profile: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.profile_failed')));
        }
    }

    public function updateProfile(EditProfile $request): SuccessResource|ErrorResource
    {
        try {
            DB::beginTransaction();
            $client = Client::find(auth('api')->id());
            if ($client) {
                $client->update($request->safe()->all());

                if ($request->has('image')) {
                    saveMedia($request, $client);
                }else{
                    $client->image      =   $client->getOriginal('image');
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
        $client = auth('api')->user();
        $client->update([
            'api_token' => null,
        ]);

        return (new SuccessResource(__('auth.logout_success')));
    }

    public function deleteAccount(Request $request): SuccessResource|ErrorResource
    {
        $client = auth('api')->user();
        if ($client) {
            $client->delete();
            return (new SuccessResource([
                'message'   => __('auth.delete_account_success'),
            ]))->withWrappData();
        }
        return (new ErrorResource(__('auth.delete_account_failed')));
    }

    protected function myCards(Request $request): SuccessResource
    {
        try{
            DB::beginTransaction();
            $client = Client::find(auth('api')->id());
            if ($client) {
                return new SuccessResource([
                    'message'   => __('auth.my_cards_success'),
                    'cards'     => (new ClientResource($client))->cards->map(function ($card) use ($request) {
                        return (new CardResource($card))->toArray($request);
                    }),
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@myCards: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.my_cards_failed')));
        }
    }

    public function addCard(StoreCardRequest $request): SuccessResource|ErrorResource
    {
        try {
            DB::beginTransaction();
            $client = Client::find(auth('api')->id());
            if ($client) {
                $client->cards()->create($request->safe()->all());
                DB::commit();
                return (new SuccessResource([
                    'message'   => __('auth.add_card_success'),
                ]))->withWrappData();
            }
            return (new ErrorResource(__('auth.add_card_failed')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@addCard: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.add_card_failed')));
        }
    }

    public function myBalance(Request $request): SuccessResource|ErrorResource
    {
        try{
            DB::beginTransaction();
            $client_balance = ClientBalance::where('client_id', auth('api')->id())->first();


            if (!$client_balance) {
                return  new ErrorResource(__('messages.this_client_has_no_balance'));
            }
            return new SuccessResource([
                'balance'   => new ClientBalanceResource($client_balance),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@myBalance: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('auth.my_balance_failed')));
        }
    }

    public function addBalance(Request $request): SuccessResource|ErrorResource
    {
        try {
            DB::beginTransaction();
            $client_balance = ClientBalance::where('client_id', auth('api')->id())->first();
            if ($client_balance) {
                $client_balance->update([
                    'balance' => $client_balance->balance + $request->balance,
                ]);
                DB::commit();
                return (new SuccessResource([
                    'message'   => __('messages.successfully_add_balance_for_this_client'),
                ]))->withWrappData();
            }else{
                $client_balance = ClientBalance::create([
                    'client_id' => auth('api')->id(),
                    'balance'   => $request->balance,
                ]);
                DB::commit();
                return (new SuccessResource([
                    'message'   => __('messages.successfully_add_balance_for_this_client'),
                ]))->withWrappData();
            }
            return (new ErrorResource(__('messages.add_balance_failed')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('website')->error('error in AuthController@addBalance: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return (new ErrorResource(__('messages.add_balance_failed')));
        }
    }


        #################### Change User Password ##########################

        public function changePasswordClient(Request $request)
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
