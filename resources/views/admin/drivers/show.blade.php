@extends('layouts.admin.app')
@section('title', __('dashboard.show_driver'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.show_driver') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.drivers.index') }}">{{ __('dashboard.drivers') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.show_driver') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <section style="width: 95%;margin: 30px auto">
        <div class="row gutters-sm">
            <div class="col-md-6 mb-2">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            @foreach ($driver->media as $media)
                                @if ($media->name == 'image')
                                    <img src="{{ asset('storage/app/public/' . $media->path) }}" alt="Admin" class="rounded-circle"
                                        width="150">
                                @endif
                            @endforeach
                            <div class="mt-2">
                                <h4>{{ $driver->full_name }}</h4>
                            </div>
                            <div class="d-flex align-items-between flex-wrap">

                            </div>
                        </div>
                    </div>
                    <!-- pictures driver -->
                    <div class="row"
                        style="display: flex;width: 100%;margin: 10px auto;justify-content: space-between;align-items: center;">
                        <div class="col-md-4 d-flex mb-2 mt-2" style="flex-direction: column; align-items:center;">
                            @foreach ($driver->media->where('name', 'image_license') as $media)
                                <img src="{{ asset('storage/app/public/' . $media->path) }}" alt=""
                                    style="width:120px;height:60px;">
                            @endforeach

                            <p class="pt-2">{{ __('dashboard.image_license') }}</p>
                        </div>
                        <div class="col-md-4 d-flex mb-2 mt-2" style="flex-direction: column; align-items:center;">
                            @foreach ($driver->media->where('name', 'image_identity') as $media)
                                <img src="{{ asset('storage/app/public/' . $media->path) }}" alt=""
                                    style="width:120px;height:60px;">
                            @endforeach
                            <p class="pt-2">{{ __('dashboard.image_identity') }}</p>
                        </div>
                        <div class="col-md-4 d-flex mb-2 mt-2" style="flex-direction: column; align-items:center;">
                            @foreach ($driver->media->where('name', 'image_car') as $media)
                                <img src="{{ asset('storage/app/public/' . $media->path) }}" alt=""
                                    style="width:120px;height:60px;">
                            @endforeach
                            <p class="pt-2">{{ __('dashboard.image_car') }}</p>
                        </div>
                    </div>
                </div>
                <!-- <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                    <h6 class="mb-0">{{ __('dashboard.image_license') }}</h6>
                                    @foreach ($driver->media->where('name', 'image_license') as $media)
    <img src="{{ asset('storage/' . $media->path) }}" alt="Admin" class="rounded-circle" width="150">
    @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                    <h6 class="mb-0">{{ __('dashboard.image_identity') }}</h6>
                                    @foreach ($driver->media->where('name', 'image_identity') as $media)
    <img src="{{ asset('storage/' . $media->path) }}" alt="Admin" class="rounded-circle" width="150">
    @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                    <h6 class="mb-0">{{ __('dashboard.image_car') }}</h6>
                                    @foreach ($driver->media->where('name', 'image_car') as $media)
    <img src="{{ asset('storage/' . $media->path) }}" alt="Admin" class="rounded-circle" width="150">
    @endforeach
                            </div>
                        </div>
                    </div> -->

            </div>
            <div class="col-md-6">
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <h6 class="mb-0">
                                    <i class="fa fa-lg fa-user text-primary"  aria-hidden="true"></i>
                                    {{ __('dashboard.full_name') }}
                                </h6>
                            </div>
                            <div class="col-sm-8 text-secondary">
                                {{ $driver->full_name }}
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4">
                                <h6 class="mb-0">
                                    <i class="fa fa-lg fa-star text-primary" aria-hidden="true"></i>
                                    {{ __('dashboard.rating') }}
                                </h6>
                            </div>
                            <div class="col-sm-8 text-secondary">
                                <div class="js-rating" style="cursor: pointer;"><i data-alt="1"
                                        class="fa fa-fw fa-star text-muted" title="Just Bad!"></i>&nbsp;<i data-alt="2"
                                        class="fa fa-fw fa-star text-muted" title="Almost There!"></i>&nbsp;<i
                                        data-alt="3" class="fa fa-fw fa-star text-muted" title="It’s ok!"></i>&nbsp;<i
                                        data-alt="4" class="fa fa-fw fa-star text-muted" title="That’s nice!"></i>&nbsp;<i
                                        data-alt="5" class="fa fa-fw fa-star text-muted" title="Incredible!"></i><input
                                        name="score" type="hidden"></div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4">
                                <h6 class="mb-0">
                                    <i class="fa fa-lg fa-envelope text-primary" aria-hidden="true"></i>
                                    {{ __('dashboard.email') }}
                                </h6>
                            </div>
                            <div class="col-sm-8 text-secondary">
                                {{ $driver->email }}
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4">
                                <h6 class="mb-0">
                                    <i class="fa fa-lg fa-phone text-primary" aria-hidden="true"></i>
                                    {{ __('dashboard.phone') }}
                                </h6>
                            </div>
                            <div class="col-sm-8 text-secondary">
                                {{ $driver->phone }}
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4">
                                <h6 class="mb-0">
                                    <i class="fa fa-lg fa-id-card text-primary" aria-hidden="true"></i>
                                    {{ __('dashboard.identity_number') }}
                                </h6>
                            </div>
                            <div class="col-sm-8 text-secondary">
                                {{ $driver->identity_number }}
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4">
                                <h6 class="mb-0">
                                    <i class="fa fa-lg fa-map-marker-alt text-primary" aria-hidden="true"></i>
                                    {{ __('dashboard.address') }}
                                </h6>
                            </div>
                            <div class="col-sm-8 text-secondary">
                                {!! $driver->address !!}
                            </div>
                        </div>

                    </div>
                </div>
    </section>

    <section style="width: 95%;margin: 20px auto">
        <!-- data car -->
        <div class="row">
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="{{ route('admin.trips.index') }}">
                    <div class="block-content block-content-full">
                        <div class="d-flex align-items-center justify-content-center p-3">
                            <div class="me-3 text-center">
                                <p class="text-muted mb-0" style="font-weight: bold">
                                    <span class="text-primary">{{ $driver->car_plate_number }}</span>
                                </p>
                                <p class="fs-3 mb-0">
                                    {{ __('dashboard.car_plate_number') }}
                                </p>

                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="{{ route('admin.trips.index') }}">
                    <div class="block-content block-content-full">
                        <div class="d-flex align-items-center justify-content-center p-3">
                            <div class="me-3 text-center">
                                <p class="text-muted mb-0" style="font-weight: bold">
                                    {{ $driver->car_model }}
                                </p>
                                <p class="fs-3 mb-0">
                                    {{ __('dashboard.car_model') }}
                                </p>

                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="{{ route('admin.trips.index') }}">
                    <div class="block-content block-content-full">
                        <div class="d-flex align-items-center justify-content-center p-3">
                            <div class="me-3 text-center">
                                <p class="text-muted mb-0" style="font-weight: bold">
                                    {{ $driver->car_color }}
                                </p>
                                <p class="fs-3 mb-0">
                                    {{ __('dashboard.car_color') }}
                                </p>

                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="{{ route('admin.trips.index') }}">
                    <div class="block-content block-content-full">
                        <div class="d-flex align-items-center justify-content-center p-3">
                            <div class="me-3 text-center">
                                <p class="text-muted mb-0" style="font-weight: bold">
                                    {{ $driver->car_brand }}
                                </p>
                                <p class="fs-3 mb-0">
                                    {{ __('dashboard.car_brand') }}
                                </p>

                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </section>
@endsection
