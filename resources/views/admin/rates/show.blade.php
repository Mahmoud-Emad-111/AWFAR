@extends('layouts.admin.app')
@section('title', __('dashboard.show_rates'))
@section('content')
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                {{ __('dashboard.awfar') }} <small>{{ __('dashboard.show_rate') }}</small>
            </h3>
        </div>
        <div class="block-content block-content-full">
            <table class="table table-bordered table-striped table-vcenter">
                <thead>
                    <tr>
                        <th class="text-center">{{ __('dashboard.client_name') }}</th>
                        <td class="text-center">
                            <a href="{{ route('admin.clients.show', [$rate->client->id]) }}">{{ $rate->client->first_name }} {{ $rate->client->last_name }}</a>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.driver_name') }}</th>
                        <td class="text-center">
                            <a href="{{ route('admin.drivers.show', [$rate->driver->id]) }}">{{ $rate->driver->first_name }} {{ $rate->driver->last_name }}</a>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.trip') }}</th>
                        <td class="text-center">
                            <a href="{{ route('admin.trips.show', [$rate->trip->id]) }}">{{ $rate->trip->id }}</a>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.rate') }}</th>
                        <td class="text-center">{{ $rate->rate }}</td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.comment') }}</th>
                        <td class="text-center">{{ $rate->comment }}</td>
                    </tr>
                    <tr>
                    <th class="text-center">{{ __('dashboard.created_at') }}</th>
                    <td class="text-center">{{ date($rate->created_at) }}</td>
                </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
