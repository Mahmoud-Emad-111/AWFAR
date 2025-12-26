@extends('layouts.admin.app')
@section('title', __('dashboard.all_invoices'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.all_invoices') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.all_invoices') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">

                <thead>
                    <tr>
                        <th class="text-center" style="width: 80px;">{{ __('dashboard.id_number') }}</th>
                        <th class="text-center">{{ __('dashboard.client_name') }}</th>
                        <th class="text-center">{{ __('dashboard.driver_name') }}</th>
                        <th class="text-center">{{ __('dashboard.trip_from') }}</th>
                        <th class="text-center">{{ __('dashboard.trip_to') }}</th>
                        <th class="text-center">{{ __('dashboard.invoice') }}</th>
                        <th class="text-center">{{ __('dashboard.coupons') }}</th>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td class="text-center">{{ $invoice->id }}</td>

                            <td class="text-center">{{ $invoice->client->first_name . ' ' . $invoice->client->last_name }}</td>
                            <td class="text-center">{{ $invoice->driver->first_name . ' ' . $invoice->driver->last_name }}</td>
                            <td class="text-center">{{ $invoice->trip->from }}</td>
                            <td class="text-center">{{ $invoice->trip->to }}</td>
                            <td class="text-center">{{ $invoice->invoice }}</td>
                            <td class="text-center">{{ $invoice->coupon->code }}</td>
                            <td class="text-center">{{ date('Y-m-d', strtotime($invoice->created_at)) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
