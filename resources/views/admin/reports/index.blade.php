@extends('layouts.admin.app')
@section('title', __('dashboard.reports'))
@section('content')
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                {{ __('dashboard.awfar') }} <small>{{ __('dashboard.all_reports') }}</small>
            </h3>
        </div>
    </div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.reports') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ __('dashboard.reports') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content">
        <h2 class="content-heading">{{ __('dashboard.reports') }}</h2>
        <div class="row">
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div>
                            <i class="fa fa-2x fa-arrow-up text-primary"></i>
                        </div>
                        <div class="ms-3 text-end">
                            <p class="fs-3 fw-medium mb-0">
                                + {{ $todays_clients }}
                            </p>
                            <p class="text-muted mb-0">
                                {{ __('dashboard.todays_passengers') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div>
                            <i class="far fa-2x fa-user-circle text-success"></i>
                        </div>
                        <div class="ms-3 text-end">
                            <p class="fs-3 fw-medium mb-0">
                                + {{ $clients_week_ago }}
                            </p>
                            <p class="text-muted mb-0">
                                {{ __('dashboard.passengers_week_ago') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                {{ $clients_month_ago }}
                            </p>
                            <p class="text-muted mb-0">
                                {{ __('dashboard.passengers_month_ago') }}
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-chart-area text-danger"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                {{ $clients_year_ago }}
                            </p>
                            <p class="text-muted mb-0">
                                {{ __('dashboard.passengers_year_ago') }}
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-box text-warning"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-shadow bg-primary" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div>
                            <i class="fa fa-2x fa-arrow-alt-circle-up text-primary-lighter"></i>
                        </div>
                        <div class="ms-3 text-end">
                            <p class="text-white fs-3 fw-medium mb-0">
                                + {{ $todays_drivers }}
                            </p>
                            <p class="text-white-75 mb-0">
                                {{ __('dashboard.todays_drivers') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-shadow bg-success" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div>
                            <i class="far fa-2x fa-user text-success-light"></i>
                        </div>
                        <div class="ms-3 text-end">
                            <p class="text-white fs-3 fw-medium mb-0">
                                + {{ $drivers_week_ago }}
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
                                {{ $drivers_month_ago }}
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
                                {{ $drivers_year_ago }}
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
            <div class="col-md-6">
                <a class="block block-rounded block-link-shadow" href="javascript:void(0)">
                    <div class="block-content block-content-full">
                        <div class="row text-center">
                            <div class="col-4 border-end">
                                <div class="py-3">
                                    <div class="item item-circle bg-body-light mx-auto">
                                        <i class="fa fa-briefcase text-primary"></i>
                                    </div>
                                    <p class="fs-3 fw-medium mt-3 mb-0">
                                        {{ $today_trips }}
                                    </p>
                                    <p class="text-muted mb-0">
                                        {{ __('dashboard.today_trips') }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-4 border-end">
                                <div class="py-3">
                                    <div class="item item-circle bg-body-light mx-auto">
                                        <i class="fa fa-chart-line text-primary"></i>
                                    </div>
                                    <p class="fs-3 fw-medium mt-3 mb-0">
                                        {{ $week_trips }}
                                    </p>
                                    <p class="text-muted mb-0">
                                        {{ __('dashboard.week_trips') }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="py-3">
                                    <div class="item item-circle bg-body-light mx-auto">
                                        <i class="fa fa-users text-primary"></i>
                                    </div>
                                    <p class="fs-3 fw-medium mt-3 mb-0">
                                        {{ $month_trips }}
                                    </p>
                                    <p class="text-muted mb-0">
                                        {{ __('dashboard.month_trips') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
                <a class="block block-rounded bg-gd-sublime" href="javascript:void(0)">
                    <div class="block-content block-content-full">
                        <div class="row text-center">
                            <div class="col-4 border-end border-black-op">
                                <div class="py-3">
                                    <div class="item item-circle bg-black-25 mx-auto">
                                        <i class="fa fa-briefcase text-white"></i>
                                    </div>
                                    <p class="text-white fs-3 fw-medium mt-3 mb-0">
                                        {{ $total_trips }}
                                    </p>
                                    <p class="text-white-75 mb-0">
                                        {{ __('dashboard.total_trips') }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-4 border-end border-black-op">
                                <div class="py-3">
                                    <div class="item item-circle bg-black-25 mx-auto">
                                        <i class="fa fa-chart-line text-white"></i>
                                    </div>
                                    <p class="text-white fs-3 fw-medium mt-3 mb-0">
                                        {{ $total_drivers}}
                                    </p>
                                    <p class="text-white-75 mb-0">
                                        {{ __('dashboard.total_drivers') }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="py-3">
                                    <div class="item item-circle bg-black-25 mx-auto">
                                        <i class="fa fa-users text-white"></i>
                                    </div>
                                    <p class="text-white fs-3 fw-medium mt-3 mb-0">
                                        {{ $total_clients }}
                                    </p>
                                    <p class="text-white-75 mb-0">
                                        {{ __('dashboard.total_passengers') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection
