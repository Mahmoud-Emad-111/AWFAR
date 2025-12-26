<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Admin\User\StoreUser;
use App\Http\Requests\Api\v1\Admin\User\UpdateUser;
use App\Http\Resources\Api\v1\Client\UserResource;
use App\Models\RoleUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->has('role_id'), fn ($q) => $q->whereRelation('roles', 'role_id', $request->role_id))
            ->paginate(config("app.pagination"));
        return $users
            ? UserResource::collection($users->load('roles'))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.user')]), 200);
    }

    public function show(Request $request, $id)
    {
        $user = User::where('id', $id)->first();
        return $user
            ? ($request->has('simple') && $request->simple === 'true'
                ? new UserResource($user)
                : new UserResource($user->load(['country', 'categories', 'roles'])))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.user')]));
    }

    public function userRoles(Request $request, $role_id)
    {
        $users = User::whereHas('roles', function ($query) use ($role_id) {
            $query->where('role_id', $role_id);
        })->get();
        return $users
            ? UserResource::collection($users->load('roles'))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.users')]));
    }

    public function store(StoreUser $request)
    {

        try {
            DB::beginTransaction();
            //create user and email_verfied_at
            $user = User::create($request->safe()->merge(['email_verified_at' => now()])->all());
            if ($request->has('role_id')) {
                //create role
                $user->roles()->attach($request->role_id);
            }
            if ($request->has('phone')) {
                $user->phone()->create(
                    $request->safe()->merge([
                        'holder_name' => $user->name,
                        'extension' => Str::random(5),
                        'country_code' => $request->country_code ?? $user->country->code
                    ])->all()
                );
            }
            if (count($request->files) > 0) {
                saveMedia($request, $user);
            }
            if ($request->has('category_id')) $user->categories()->sync($request->category_id);
            DB::commit();
            return new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.user')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in UserController@store: {$e->getMessage()} at Line: {$e->getLine()}");
            return new ErrorResource(__('admin.error', ['attribute' => __('attributes.user')]));
        }
    }

    public function update(UpdateUser $request, $id)
    {
        try {

            if ($user = User::find($id)) {
                if (!empty($request->safe()->all())) {
                    DB::beginTransaction();
                    $user->update($request->safe()->merge(['email_verified_at' => now()])->all());
                    if ($request->has('role_id')) {
                        $user->roles()->sync($request->role_id);
                    }
                    if ($request->has('phone')) {
                        $user->phone()->updateOrCreate(
                            ['phoneable_id' => $user->id, 'phoneable_type' => $user->getMorphClass()],
                            $request->safe()->merge([
                                'holder_name' => $user->name,
                                'extension' => Str::random(5),
                                'country_code' => $request->country_code ?? $user->country->code
                            ])->all()
                        );
                    }
                    if (count($request->files) > 0) {
                        saveMedia($request, $user);
                    }
                    if ($request->has('category_id')) $user->categories()->sync($request->category_id);
                    DB::commit();
                    return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.user')]));
                }
                if ($request->has('phone')) {
                    $user->phone()->updateOrCreate(
                        ['phoneable_id' => $user->id, 'phoneable_type' => $user->getMorphClass()],
                        $request->safe()->merge([
                            'holder_name' => $user->name,
                            'extension' => Str::random(5),
                            'country_code' => $request->country_code ?? $user->country->code
                        ])->all()
                    );
                }
                if (count($request->files) > 0) {
                    saveMedia($request, $user);
                }
                $user->categories()->sync($request->category_id);
                DB::commit();
                return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.user')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.user')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in UserController@update: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.user')]));
        }
    }
}
