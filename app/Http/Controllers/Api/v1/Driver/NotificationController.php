<?php

namespace App\Http\Controllers\Api\v1\Driver;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Driver\NotificationResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection | ErrorResource
     */
    public function index()
    {
        $notifications = auth()->guard('driver')->user()->notifications()->paginate(config('app.pagination'));
        return count($notifications) > 0
            ? NotificationResource::collection($notifications)
            : ErrorResource::make(__('admin.not_found', ['attribute' => __('admin.notifications')]) , 200);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return NotificationResource | ErrorResource
     */
    public function show($id)
    {
        $notification = auth()->guard('driver')->user()->notifications()->find($id);
        return $notification
            ? NotificationResource::make($notification)
            : ErrorResource::make(__('admin.not_found', ['attribute' => __('admin.notification')]) , 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return NotificationResource | ErrorResource
     */
    public function update($id)
    {
        $notification = auth()->guard('driver')->user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
            return NotificationResource::make($notification);
        }
        return ErrorResource::make(__('admin.not_found', ['attribute' => __('admin.notification')]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return SuccessResource | ErrorResource
     */
    public function destroy($id)
    {
        $notification = auth()->guard('driver')->user()->notifications()->find($id);
        if ($notification) {
            $notification->delete();
            return SuccessResource::make(__('admin.deleted_successfully', ['attribute' => __('admin.notification')]));
        }
        return ErrorResource::make(__('admin.not_found', ['attribute' => __('admin.notification')]));
    }

    /**
     * Mark all notifications as read.
     *
     * @return SuccessResource | ErrorResource
     */
    public function markAllAsRead()
    {
        $notifications = auth()->guard('driver')->user()->unreadNotifications;
        if (count($notifications) > 0) {
            $notifications->markAsRead();
            return SuccessResource::make(__('admin.updated_successfully', ['attribute' => __('admin.notifications')]));
        }
        return ErrorResource::make(__('admin.not_found', ['attribute' => __('admin.notifications')]));
    }
}
