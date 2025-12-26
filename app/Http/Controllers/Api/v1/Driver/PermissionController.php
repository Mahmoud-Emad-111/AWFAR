<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Resources\Api\v1\ErrorResource;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Admin\PermissionResource;
use App\Models\Role;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection | ErrorResource
     */
    public function index($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.role')]));
        }else{
            $permissions = $role->permissions()->paginate(config("app.pagination"));
            return count($permissions) > 0
                ? PermissionResource::collection($permissions)
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.permission')]) , 200);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return PermissionResource | ErrorResource
     */
    public function show(Request $request, $id)
    {
        $permission = Permission::find($id);
        return $permission
            ? ($request->has("simple") && $request->simple === "true"
                ? new PermissionResource($permission)
                : new PermissionResource($permission->load("subPermissions")))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.permission')]) , 200);
    }
}
