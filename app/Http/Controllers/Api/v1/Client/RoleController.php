<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Admin\RoleResource;
use App\Http\Requests\Api\v1\Admin\Role\StoreRole;
use App\Http\Requests\Api\v1\Admin\Role\UpdateRole;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return AnonymousResourceCollection | ErrorResource
     */
    public function index()
    {
        $roles = Role::paginate(config("app.pagination"));
        return $roles
            ? RoleResource::collection($roles)
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.role')]) , 200);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return RoleResource | ErrorResource
     */
    public function show(Request $request, $id)
    {
        $role = Role::find($id);
        return $role
            ? ($request->has("simple") && $request->simple === "true"
                ? new RoleResource($role)
                : new RoleResource($role->load("permissions")))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.role')]) , 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreRole $request
     * @return SuccessResource | ErrorResource
     */
    public function store(StoreRole $request)
    {
        try {
            DB::beginTransaction();
            $role = Role::create(["name" => $request->name]);
            $role->subPermissions()->sync($request->sub_permissions);
            DB::commit();
            return new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.role')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in RoleController@store: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.role')]));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateRole $request
     * @param int $id
     * @return SuccessResource|ErrorResource
     */
    public function update(UpdateRole $request, $id)
    {
        try {
            if ($role = Role::find($id)) {
                DB::beginTransaction();
                if($request->has("name")){
                    $role->update(["name" => $request->name]);
                }
                $role->subPermissions()->sync($request->sub_permissions);
                DB::commit();
                return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.role')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.role')]));
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            Log::channel('admin')->error("Error in RoleController@update: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.role')]));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return SuccessResource|ErrorResource
     */
    public function destroy($id)
    {
        try {
            if ($role = Role::find($id)) {
                if (!$role->users()->exists()) {
                    DB::beginTransaction();
                    $role->delete();
                    $role->users()->detach();
                    $role->subPermissions()->detach();
                    DB::commit();
                    return new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.role')]));
                }
                return new ErrorResource(__('admin.cant_delete', ['attribute' => __('attributes.role')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.role')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in RoleController@destroy: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.role')]));
        }
    }
}
