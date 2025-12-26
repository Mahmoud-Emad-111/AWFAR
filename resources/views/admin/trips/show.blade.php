@extends('layouts.admin.app')
@section('title' , __('dashboard.show_trip'))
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
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.trips.index') }}">{{ __('dashboard.trips') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.show_trip') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div class="block-content block-content-full">
            <table class="table table-bordered table-striped table-vcenter">
                <thead>
                <tr>
                    <th class="text-center">{{__('dashboard.client')}}</th>
                    <td class="text-center">{{ $trip->client->first_name }} {{ $trip->client->last_name }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.driver') }}</th>
                    <td class="text-center">{{ $trip->driver->first_name }} {{ $trip->driver->last_name }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.type_trip') }}</th>
                    <td class="text-center">{{ $trip->typeTrip->data->where('lang_id', $lang_id)->first() != null?
                           $trip->typeTrip->data->where('lang_id', $lang_id)->first()->name :
                           $trip->typeTrip->data->first()->name }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.start_at') }}</th>
                    <td class="text-center">{{ date('Y-m-d', strtotime($trip->start_at)) }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.end_at') }}</th>
                    <td class="text-center">{{ date('Y-m-d', strtotime($trip->end_at)) }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.status') }}</th>
                    <td class="text-center">
                        @if ($trip->status == 'pending')
                            <span class="badge badge-warning">{{ $trip->status }}</span>
                        @elseif ($trip->status == 'accepted')
                            <span class="badge badge-success">{{ $trip->status }}</span>
                        @elseif ($trip->status == 'completed')
                            <span class="badge badge-primary">{{ $trip->status }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.price') }}</th>
                    <td class="text-center">{{ $trip->price }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.from') }}</th>
                    <td class="text-center">{{ $trip->from }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.to') }}</th>
                    <td class="text-center">{{ $trip->to }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.created_at') }}</th>
                    <td class="text-center">{{ date('Y-m-d', strtotime($trip->created_at)) }}</td>

                </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
