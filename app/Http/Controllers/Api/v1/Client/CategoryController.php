<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Admin\Category\StoreCategory;
use App\Http\Requests\Api\v1\Admin\Category\UpdateCategory;
use App\Http\Resources\Api\v1\Client\TypeTripResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //get all categories
        $categories = Category::paginate(config("app.pagination"));

        return Count($categories) > 0
            ? TypeTripResource::collection($categories)
            : new ErrorResource(__('client.not_found', ['attribute' => __('attributes.category')]) , 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return SuccessResource | ErrorResource
     */
    public function store(StoreCategory $request)
    {
        try {
            DB::beginTransaction();
            $category = Category::create(["is_available" => $request->is_available]);
            $category->data()->create([
                "lang" => app()->getLocale(),
                "name" => $request->name,
            ]);
            DB::commit();
            return new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.category')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error('Error in CategoryController@store: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.category')]));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return TypeTripResource | ErrorResource
     */
    public function show(Request $request, $id)
    {
        $category = Category::with([
            "data" => function ($query) {
                $query->where("lang", app()->getLocale())->get();
            },
        ])->find($id);

        return ($category)
            ? ($request->has("simple") && $request->simple === 'true')
            ? new TypeTripResource($category)
            : new TypeTripResource($category->load(['users', 'labs']))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.category')]) , 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return ErrorResource | SuccessResource
     */
    public function update(UpdateCategory $request, $id)
    {
        try {
            if ($category = Category::find($id)) {
                if (!empty($request->safe()->all())) {
                    DB::beginTransaction();
                    if ($request->has("is_available")) {
                        $category->update([
                            "is_available" => $request->is_available,
                        ]);
                    }
                    if ($request->has("name")) {
                        $category->data()->whereLang($request->lang ?? app()->getLocale())->updateOrCreate(
                            ['lang' => $request->lang ?? app()->getLocale()],
                            ['name' => $request->name, 'lang' => $request->lang ?? app()->getLocale()]
                        );
                    }
                    DB::commit();
                    return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.category')]));
                }
                return new ErrorResource(__('admin.must_enter_data', ['attribute' => __('attributes.category'), 'action' => __('admin.update')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.category')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error('Error in CategoryController@update: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.category')]));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return SuccessResource | ErrorResource
     */
    public function destroy($id)
    {
        try {
            if ($category = Category::find($id)) {
                DB::beginTransaction();
                $category->delete();
                $category->data()->delete();
                $category->users()->detach();
                $category->labs()->delete();
                DB::commit();
                return new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.category')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.category')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error('Error in CategoryController@destroy: ' . $e->getMessage() . ' at Line: ' . $e->getLine() . ' in File: ' . $e->getFile());
            return new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.category')]));
        }
    }
}
