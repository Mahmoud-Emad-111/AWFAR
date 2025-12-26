@extends('layouts.admin.app')
@section('title' , __('dashboard.create_trip'))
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
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.create_trip') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Page Content -->
    <style>
        .required:after {
            content: " *";
            color: red;
        }
    </style>
    <div class="content">
        <!-- Elements -->
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">{{ __('dashboard.create_trip') }}</h3>
            </div>
            <div class="block-content">
                <form action="{{ route('admin.trips.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Basic Elements -->
                    <h2 class="content-heading pt-0">{{ __('dashboard.create') }}</h2>
                    <div class="row push">
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label class="form-label required" for="client_id">{{ __('dashboard.client') }}</label>
                                <select class="form-control" id="client_id" name="client_id">
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->first_name }} {{ $client->last_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('client_id'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('client_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="driver_id">{{ __('dashboard.driver') }}</label>
                                <select class="form-control" id="driver_id" name="driver_id">
                                    @foreach ($drivers as $driver)
                                        <option value="{{ $driver->id }}">{{ $driver->first_name }} {{ $driver->last_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('driver_id'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('driver_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="type_trip_id">{{ __('dashboard.type_trip') }}</label>
                                <select class="form-control" id="type_trip_id" name="type_trip_id">
                                    @foreach ($typeTrips as $type_trip)
                                        <option value="{{ $type_trip->id }}">
                                            {{ $type_trip->data->first()->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('type_trip_id'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('type_trip_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="start_at">{{ __('dashboard.start_at') }}</label>
                                <input type="date" class="form-control" id="start_at" name="start_at">
                                @if ($errors->has('start_at'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('start_at') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="end_at">{{ __('dashboard.end_at') }}</label>
                                <input type="date" class="form-control" id="end_at" name="end_at">
                                @if ($errors->has('end_at'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('end_at') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="status">{{ __('dashboard.status') }}</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="pending">{{ __('dashboard.pending') }}</option>
                                    <option value="accepted">{{ __('dashboard.accepted') }}</option>
                                    <option value="completed">{{ __('dashboard.completed') }}</option>
                                    <option value="canceled">{{ __('dashboard.canceled') }}</option>
                                </select>
                                @if ($errors->has('status'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="price">{{ __('dashboard.price') }}</label>
                                <input type="number" class="form-control" id="price" name="price">
                                @if ($errors->has('price'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('price') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="from">{{ __('dashboard.from') }}</label>
                                <input type="text" class="form-control" id="from" name="from">
                                @if ($errors->has('from'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('from') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="to">{{ __('dashboard.to') }}</label>
                                <input type="text" class="form-control" id="to" name="to">
                                @if ($errors->has('to'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('to') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-6 d-flex justify-content-between"
                                 style="margin-top: 20px;text-align: center">
                                <!-- button back -->
                                <a href="{{ route('admin.trips.index') }}" class="btn btn-danger">
                                    <i class="fa fa-arrow-left"></i>
                                    {{ __('dashboard.back') }}
                                </a>
                                <input class="btn btn-primary" type="submit" value="{{ __('dashboard.save') }}">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- END Elements -->
    </div>
    <!-- END Page Content -->
@endsection
@push('js')
    <script type="text/javascript">

    $(document).ready(function() {
    $('.js-example-basic-multiple').select2();
    });
</script>
@endpush
