<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Admin\CorrectActionType\{StoreCorrectActionTypeRequest, UpdateCorrectActionTypeRequest};
use App\Http\Resources\Api\v1\{Admin\CorrectActionTypeResource, SuccessResource, ErrorResource};
use App\Models\CorrectActionType;
use Illuminate\Support\Facades\Log;

class CorrectActionTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection | ErrorResource
     */
    public function index()
    {
        $correctActionTypes = CorrectActionType::paginate(config('app.pagination'));
        return count($correctActionTypes) > 0
            ? CorrectActionTypeResource::collection($correctActionTypes)
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.correct_action_type')]) , 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \App\Http\Requests\Api\v1\Admin\CorrectActionType\StoreCorrectActionTypeRequest $request
     * @return SuccessResource | ErrorResource
     */
    public function store(StoreCorrectActionTypeRequest $request)
    {
        try {
            $correctActionType = CorrectActionType::create($request->safe()->all());
            return $correctActionType
                ? new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.correct_action_type')]))
                : new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.correct_action_type')]));
        } catch (\Exception $e) {
            Log::channel('admin')->error("Error in CorrectActionTypeController@store: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.correct_action_type')]));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return CorrectActionTypeResource | ErrorResource
     */
    public function show(int $id)
    {
        $correctActionType = CorrectActionType::find($id);
        return $correctActionType
            ? new CorrectActionTypeResource($correctActionType)
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.correct_action_type')]) , 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCorrectActionTypeRequest $request
     * @param int $id
     * @return ErrorResource | SuccessResource
     */
    public function update(UpdateCorrectActionTypeRequest $request, int $id)
    {
        try {
            if (!empty($request->safe()->all())) {
                $correctActionType = CorrectActionType::find($id);
                return $correctActionType
                    ? ($correctActionType->update($request->safe()->all())
                        ? new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.correct_action_type')]))
                        : new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.correct_action_type')])))
                    : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.correct_action_type')]));
            }
            return new ErrorResource(__('admin.must_enter_data', ['attribute' => __('attributes.correct_action_type'), 'action' => __('admin.update')]));
        } catch (\Exception $e) {
            Log::channel('admin')->error("Error in CorrectActionTypeController@update: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.correct_action_type')]));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return SuccessResource | ErrorResource
     */
    public function destroy(int $id)
    {
        try {
            $correctActionType = CorrectActionType::find($id);
            return $correctActionType
                ? ($correctActionType->delete()
                    ? new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.correct_action_type')]))
                    : new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.correct_action_type')])))
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.correct_action_type')]));
        } catch (\Exception $e) {
            Log::channel('admin')->error("Error in CorrectActionTypeController@destroy: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.correct_action_type')]));
        }
    }
}
