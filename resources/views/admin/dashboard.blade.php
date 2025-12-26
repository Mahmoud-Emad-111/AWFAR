@extends('layouts.admin.app')

@section('content')
    <!-- Hero -->
    <!-- END Hero -->
    <!-- Page Content -->
    <div class="content">
        <div class="row">

            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-shadow bg-primary" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center flex-grow-1">
                        <div class="w-100">
                            <div class="item rounded-3 bg-body mx-auto my-3">
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="fs-1 fw-bold">{{ $total_drivers }}</div>
                            <div class="text-muted mb-3"></div>
                            <div
                                class="d-inline-block px-3 py-1 rounded-pill fs-sm fw-semibold text-warning bg-warning-light">
                                {{ __('dashboard.total_drivers') }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="block block-rounded text-center d-flex flex-column flex-grow-1">
                <div class="block-content block-content-full d-flex align-items-center flex-grow-1">
                    <div class="w-100">
                        <div class="item rounded-3 bg-body mx-auto my-3">
                            <i class="fa fa-users"></i>
                        </div>
                        <div class="fs-1 fw-bold">{{ $total_drivers }}</div>
                        <div class="text-muted mb-3"></div>
                        <div
                            class="d-inline-block px-3 py-1 rounded-pill fs-sm fw-semibold text-warning bg-warning-light">
                            {{ __('dashboard.total_drivers') }}
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-shadow bg-success" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div>
                            <i class="far fa-2x fa-user text-success-light"></i>
                        </div>
                        <div class="ms-3 text-end">
                            <p class="text-white fs-3 fw-medium mb-0">
                                + {{ $monthly_trips }}
                            </p>
                            <p class="text-white-75 mb-0">
                                {{ __('dashboard.drivers_week_ago') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-shadow bg-danger" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="text-white fs-3 fw-medium mb-0">
                                {{ $total_trips }}
                            </p>
                            <p class="text-white-75 mb-0">
                                {{ __('dashboard.drivers_month_ago') }}
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-chart-line text-black-50"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-shadow bg-warning" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="text-white fs-3 fw-medium mb-0">
                                {{ $total_trips }}
                            </p>
                            <p class="text-white-75 mb-0">
                                {{ __('dashboard.drivers_year_ago') }}
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-boxes text-black-50"></i>
                        </div>
                    </div>
                </a>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="block block-rounded block-mode-loading-refresh">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            {{ __('dashboard.latest_registered_drivers') }}
                        </h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-toggle="block-option"
                                    data-action="state_toggle" data-action-mode="demo">
                                <i class="si si-refresh"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">
                        <table class="table table-striped table-hover table-borderless table-vcenter fs-sm">
                            <thead>
                            <tr class="text-uppercase">
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($latest_registered_drivers as $driver)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $driver->first_name . ' ' . $driver->last_name }}</span>
                                    </td>
                                    <td class="text-center text-nowrap fw-medium">
                                       <!-- latest registered drivers by created_at -->
                                        {{ $driver->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="block-content block-content-full block-content-sm bg-body-light fs-sm text-center">
                        <a class="fw-medium" href="{{ route('admin.drivers.index') }}">
                            {{ __('dashboard.view_all_drivers') }}
                            <i class="fa fa-arrow-right ms-1 opacity-25"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="block block-rounded block-mode-loading-refresh">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">
                            {{ __('dashboard.latest_registered_passengers') }}
                        </h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-toggle="block-option"
                                    data-action="state_toggle" data-action-mode="demo">
                                <i class="si si-refresh"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">
                        <table class="table table-striped table-hover table-borderless table-vcenter fs-sm">
                            <thead>
                            <tr class="text-uppercase">
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($latest_registered_passengers as $passenger)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $passenger->first_name . ' ' . $passenger->last_name }}</span>
                                    </td>
                                    <td class="text-center text-nowrap fw-medium">
                                       <!-- latest registered drivers by created_at -->
                                        {{ $passenger->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="block-content block-content-full block-content-sm bg-body-light fs-sm text-center">
                        <a class="fw-medium" href="{{ route('admin.clients.index') }}">
                            {{ __('dashboard.view_all_passengers') }}
                            <i class="fa fa-arrow-right ms-1 opacity-25"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 d-flex flex-column">

                <div class="block block-rounded text-center d-flex flex-column flex-grow-1">
                    <div class="block-content block-content-full d-flex align-items-center flex-grow-1">
                        <div class="w-100">
                            <div class="item rounded-3 bg-body mx-auto my-3">
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="fs-1 fw-bold">{{ $total_drivers }}</div>
                            <div class="text-muted mb-3"></div>
                            <div
                                class="d-inline-block px-3 py-1 rounded-pill fs-sm fw-semibold text-warning bg-warning-light">
                                {{ __('dashboard.total_drivers') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="block block-rounded text-center d-flex flex-column flex-grow-1">
                    <div class="block-content block-content-full d-flex align-items-center flex-grow-1">
                        <div class="w-100">
                            <div class="item rounded-3 bg-body mx-auto my-3">
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="fs-1 fw-bold">{{ $total_passengers }}</div>
                            <div class="text-muted mb-3"></div>
                            <div
                                class="d-inline-block px-3 py-1 rounded-pill fs-sm fw-semibold text-warning bg-warning-light">
                                {{ __('dashboard.total_passengers') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- END Page Content -->
@endsection
