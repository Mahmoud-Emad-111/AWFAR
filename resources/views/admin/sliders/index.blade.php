@extends('layouts.admin.app')
@section('title' , __('dashboard.sliders'))
@section('content')
    <!-- Dynamic Table with Export Buttons -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.sliders') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.sliders') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="block block-rounded">

        <div style="margin: 10px 10px 0 0;">
        @can('create_slider')
                    <a class="btn btn-outline-success m-2"
                        href="{{ route('admin.sliders.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_slider') }}</a>
                @endcan
                @include('layouts.admin._message')
        </div>
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">

                <thead>
                    <tr>
                        <th class="text-center" style="width: 80px;">#</th>
                        <th class="text-center">{{ __('dashboard.title') }}</th>
                        <th class="text-center">{{ __('dashboard.status') }}</th>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                        <th class="text-center">{{ __('dashboard.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sliders as $slider)
                        <tr>
                            <td class="text-center">{{ $slider->id }}</td>

                            <td class="text-center">
                                {{ $slider->data->where('lang_id', $lang_id)->first() != null?
                                $slider->data->where('lang_id', $lang_id)->first()->title :
                                $slider->data->first()->title }}
                            </td>
                            <td class="text-center">
                                @if ($slider->status == 1)
                                    <span class="badge badge-pill bg-success">{{ __('dashboard.active') }}</span>
                                @else
                                    <span class="badge badge-pill bg-primary">{{ __('dashboard.inactive') }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ date('Y-m-d', strtotime($slider->created_at)) }}</td>
                            <td class="text-center">
                                @can('show_slider')
                                    <button class="btn btn-success">
                                        <a href="{{ route('admin.sliders.show', [$slider->id]) }}"
                                            class="text-secondary font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Show slider">
                                            <i class="fa fa-eye"></i>
                                        </a></button>
                                @endcan
                                @can('edit_slider')
                                    <button class="btn btn-info">
                                        <a href="{{ route('admin.sliders.edit', [$slider->id]) }}"
                                            class="text-secondary font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Edit slider">
                                            <i class="fa fa-edit"></i>
                                        </a></button>
                                @endcan
                                @can('delete_slider')
                                    <form action="{{ route('admin.sliders.destroy', [$slider->id]) }}" method="post"
                                        style="display: inline-block">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}
                                        <button class="btn btn-danger" type="submit">
                                            <a href="#" class="text-secondary font-weight-bold text-xs"
                                                data-toggle="tooltip" data-original-title="Delete slider">
                                                <i class="fa fa-trash"></i>
                                            </a></button>
                                    @endcan
                                </form><!-- end of form -->
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
