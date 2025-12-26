@extends('layouts.admin.app')
@section('title' , __('dashboard.trips'))
@section('content')


    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.trips') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.trips') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
        @can('create_trip')
                    <a class="btn btn-outline-success m-2" href="{{ route('admin.trips.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_trip') }}</a>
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
                        <th class="text-center">{{ __('dashboard.client') }}</th>
                        <th class="text-center">{{ __('dashboard.driver') }}</th>
                        <th class="text-center">{{ __('dashboard.type_trip') }}</th>
                        <th class="text-center">{{ __('dashboard.start_at') }}</th>
                        <th class="text-center">{{ __('dashboard.end_at') }}</th>
                        <th class="text-center">{{ __('dashboard.status') }}</th>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                        <th class="text-center">{{ __('dashboard.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trips as $trip)
                        <tr>
                            <td class="text-center">{{ $trip->id }}</td>

                            <td class="text-center">
                                <a href="{{ route('admin.clients.show', [$trip->client->id]) }}">
                                    {{ $trip->client->full_name }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.drivers.show', [$trip->driver->id]) }}">
                                    {{ $trip->driver->full_name }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.type_trips.show', [$trip->typeTrip->id]) }}">
                                {{ $trip->typeTrip->data->where('lang_id', $lang_id)->first() != null?
                                           $trip->typeTrip->data->where('lang_id', $lang_id)->first()->name :
                                           $trip->typeTrip->data->first()->name }}
                            </td>
                            <td class="text-center">{{ date('Y-m-d', strtotime($trip->start_at)) }}</td>
                            <td class="text-center">{{ date('Y-m-d', strtotime($trip->end_at)) }}</td>
                            <td class="text-center">
                                @if ($trip->status == 'pending')
                                    <span class="badge badge-warning" style="color: gold;font-size: 14px;">{{ $trip->status }}</span>
                                @elseif ($trip->status == 'accepted')
                                    <span class="badge badge-success" style="color: blue;font-size: 14px;">{{ $trip->status }}</span>
                                    @elseif ($trip->status == 'completed')
                                    <span class="badge badge-primary" style="color: green;font-size: 14px;">{{ $trip->status }}</span>
                                @else
                                    <span class="badge badge-danger" style="color: red;font-size: 14px;">{{ $trip->status }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ date('Y-m-d', strtotime($trip->created_at)) }}</td>
                            <td class="text-center">
                                @can('show_trip')
                                    <button class="btn btn-primary">
                                        <a href="{{ route('admin.trips.show', [$trip->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Show trip">
                                            <i class="fa fa-eye"></i>
                                        </a></button>
                                @endcan
                                @can('edit_trip')
                                    <button class="btn btn-primary">
                                        <a href="{{ route('admin.trips.edit', [$trip->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Edit trip">
                                            <i class="fa fa-edit"></i>
                                        </a></button>
                                @endcan
                                @can('delete_trip')
                                    <form action="{{ route('admin.trips.destroy', [$trip->id]) }}" method="post" style="display: inline-block">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}
                                        <button class="btn btn-primary" type="submit">
                                            <a href="#" class="text-wihte font-weight-bold text-xs"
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
