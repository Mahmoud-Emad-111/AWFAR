@extends('layouts.admin.app')
@section('title', __('dashboard.client_rates'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.client_rates') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.client_rates') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
            @include('layouts.admin._message')
        </div>
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">

                <thead>
                <tr>
                    <th class="text-center" >{{ __('dashboard.id_number') }}</th>
                    <th class="text-center" >{{ __('dashboard.client_name') }}</th>
                    <th class="text-center">{{ __('dashboard.driver_name') }}</th>
                    <th class="text-center">{{ __('dashboard.trip_from') }}</th>
                    <th class="text-center">{{ __('dashboard.trip_to') }}</th>
                    <th class="text-center">{{ __('dashboard.rate') }}</th>
                    <th class="text-center">{{ __('dashboard.created_at') }}</th>
                    <th class="text-center">{{ __('dashboard.action') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($rates as $rate)
                    <tr>
                        <td class="text-center">{{ $rate->id }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.rates.show', [$rate->id]) }}">{{ $rate->client->first_name }} {{ $rate->client->last_name }}</a>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.rates.show', [$rate->id]) }}">{{ $rate->driver->first_name }} {{ $rate->driver->last_name }}</a>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.rates.show', [$rate->id]) }}">{{ $rate->trip->trip_from }}</a>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.rates.show', [$rate->id]) }}">{{ $rate->trip->trip_to }}</a>
                        </td>
                        <td class="text-center">{{ $rate->rate }}</td>
                        <td class="text-center">{{ date('Y-m-d', strtotime($rate->created_at)) }}</td>
                        <td class="text-center">
                            @can('show_rate')
                                <button class="btn btn-primary">
                                    <a href="{{ route('admin.rates.show', [$rate->id]) }}"
                                       class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                       data-original-title="Show user">
                                        <i class="fa fa-eye"></i>
                                    </a></button>
                            @endcan
                            @can('delete_rate')
                                <form action="{{ route('admin.rates.destroy', [$rate->id]) }}" method="post"
                                      style="display: inline-block">
                                    {{ csrf_field() }}
                                    {{ method_field('delete') }}
                                    <button class="btn btn-primary" type="submit">
                                        <a href="#" class="text-white font-weight-bold text-xs"
                                           data-toggle="tooltip" data-original-title="Delete user">
                                            <i class="fa fa-trash"></i>
                                        </a></button>
                                </form><!-- end of form -->
                            @endcan
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
