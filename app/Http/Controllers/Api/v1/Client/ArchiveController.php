<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Admin\Archive\{StoreArchiveRequest, UpdateArchiveRequest};
use App\Http\Resources\Api\v1\{Admin\FavoriteResource, ErrorResource, SuccessResource};
use App\Models\{Archive, ArchiveType};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log, Storage};

class ArchiveController extends Controller
{
    public function index($archive_type_slug)
    {
        if ($archiveType = ArchiveType::whereRelation('data', 'slug', $archive_type_slug)->first()) {
            $archives = Archive::whereArchiveTypeId($archiveType->id)->paginate(config('app.pagination'));
            return Count($archives) > 0
                ? FavoriteResource::collection($archives)
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive')]));
        }
        return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive_type')]));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreArchiveRequest $request
     * @param $archive_type_slug
     * @return ErrorResource | SuccessResource
     */
    public function store(StoreArchiveRequest $request, $archive_type_slug)
    {
        try {
            DB::beginTransaction();
            if ($archiveType = ArchiveType::whereRelation('data', 'slug', $archive_type_slug)->first()) {
                Archive::create([
                    'name'              => $request->name,
                    'description'       => $request->description,
                    'archive_type_id'   => $archiveType->id,
                    'file_date'         => $request->file_date,
                    'file_path'         => Storage::disk('public')->putFile(strtolower(class_basename(Archive::class)) . "/" . now()->format("Y_m_d"), $request->file('file')),
                    'file_extension'    => $request->file('file')->getClientOriginalExtension(),
                ]);
                DB::commit();
                return new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.archive')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive_type')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in ArchiveController@store: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.archive')]));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request
     * @param $archive_type_slug
     * @param $id
     * @return ErrorResource | FavoriteResource
     */
    public function show(Request $request, $archive_type_slug, $id)
    {
        if ($archiveType = ArchiveType::whereRelation('data', 'slug', $archive_type_slug)->first()) {
            $archive = Archive::whereId($id)->whereArchiveTypeId($archiveType->id)->first();
            return $archive
                ? ($request->has("simple") && $request->simple === 'true')
                    ? new FavoriteResource($archive)
                    : new FavoriteResource($archive->load('archiveType.data'))
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive')]));
        }
        return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive_type')]));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateArchiveRequest $request
     * @param $archive_type_slug
     * @param $id
     * @return ErrorResource | SuccessResource
     */
    public function update(UpdateArchiveRequest $request, $archive_type_slug, $id)
    {
        try {
            DB::beginTransaction();
            if ($archiveType = ArchiveType::whereRelation('data', 'slug', $archive_type_slug)->first()) {
                if ($archive = Archive::whereId($id)->whereArchiveTypeId($archiveType->id)->first()) {
                    if (!empty($request->safe()->all())) {
                        $archive->update($request->safe()->except('file'));
                        if ($request->hasFile('file')) {
                            $archive->update([
                                'file_path' => Storage::disk('public')->putFile(strtolower(class_basename(Archive::class)) . "/" . now()->format("Y_m_d"), $request->file('file')),
                                'file_extension' => $request->file('file')->getClientOriginalExtension(),
                            ]);
                        }
                        DB::commit();
                        return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.archive')]));
                    }
                    return new ErrorResource(__('admin.must_enter_data', ['attribute' => __('attributes.archive')]));
                }
                return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive_type')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in ArchiveController@update: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.archive')]));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $archive_type_slug
     * @param $id
     * @return SuccessResource | ErrorResource
     */
    public function destroy($archive_type_slug, $id)
    {
        try {
            DB::beginTransaction();
            if ($archiveType = ArchiveType::whereRelation('data', 'slug', $archive_type_slug)->first()) {
                if ($archive = Archive::whereId($id)->whereArchiveTypeId($archiveType->id)->first()) {
                    $archive->delete();
                    unlink(storage_path("app/public/$archive->file_path"));
                    DB::commit();
                    return new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.archive')]));
                }
                return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.archive_type')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in ArchiveController@destroy: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.archive')]));
        }
    }
}
