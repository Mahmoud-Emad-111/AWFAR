@extends('layouts.admin.app')
@section('title', __('dashboard.type_trips'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.type_trips') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.type_trips') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
        @can('create_type_trip')
                    <a class="btn btn-outline-success m-2" href="{{ route('admin.type_trips.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_type_trip') }}</a>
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
                        <th class="text-center">{{ __('dashboard.name') }}</th>
                        <th class="text-center">{{ __('dashboard.price') }}</th>
                        <th class="text-center">{{ __('dashboard.is_active') }}</th>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                        <th class="text-center">{{ __('dashboard.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($type_trips as $type_trip)
                        <tr>
                            <td class="text-center">{{ $type_trip->id }}</td>

                            <td class="text-center">
                                {{ $type_trip->data->where('lang_id', $lang_id)->first() != null?
                               $type_trip->data->where('lang_id', $lang_id)->first()->name :
                               $type_trip->data->first()->name }}
                            </td>
                            <td class="text-center">{{ $type_trip->price }}</td>
                            <td class="text-center">
                                @if ($type_trip->is_active == 1)
                                    <span class="badge badge-pill bg-success">{{ __('dashboard.active') }}</span>
                                @else
                                    <span class="badge badge-pill bg-primary">{{ __('dashboard.inactive') }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ date('Y-m-d', strtotime($type_trip->created_at)) }}</td>
                            <td class="text-center">
                                @can('show_type_trip')
                                    <button class="btn btn-primary">
                                        <a href="{{ route('admin.type_trips.show', [$type_trip->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Show type_trip">
                                            <i class="fa fa-eye"></i>
                                        </a></button>
                                @endcan
                                @can('edit_type_trip')
                                    <button class="btn btn-primary">
                                        <a href="{{ route('admin.type_trips.edit', [$type_trip->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Edit type_trip">
                                            <i class="fa fa-edit"></i>
                                        </a></button>
                                @endcan
                                @can('delete_type_trip')
                                    <form action="{{ route('admin.type_trips.destroy', [$type_trip->id]) }}" method="post" style="display: inline-block">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}
                                        <button class="btn btn-primary" type="submit">
                                            <a href="#" class="text-white font-weight-bold text-xs"
                                                data-toggle="tooltip" data-original-title="Delete Category">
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
