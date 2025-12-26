@extends('layouts.admin.app')
@section('title', __('dashboard.add_driver'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.add_driver') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.drivers.index') }}">{{ __('dashboard.drivers') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.add_driver') }}</li>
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
                <h3 class="block-title">{{ __('dashboard.add_driver') }}</h3>
            </div>
            <div class="block-content">
                <form action="{{ route('admin.drivers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Basic Elements -->
                    <h2 class="content-heading pt-0">{{ __('dashboard.create') }}</h2>
                    <div class="row push">

                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label class="form-label required" for="full_name">{{ __('dashboard.full_name') }}</label>
                                <input type="text" class="form-control" id="full_name" name="full_name"
                                       placeholder="{{__('dashboard.full_name')}}" value="{{ old('full_name') }}">
                                @if ($errors->has('full_name'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('full_name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="email">{{ __('dashboard.email') }}</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="{{__('dashboard.email')}}" value="{{ old('email') }}">
                                @if ($errors->has('email'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="phone">{{ __('dashboard.phone') }}</label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                       placeholder="{{__('dashboard.phone')}}" value="{{ old('phone') }}">
                                @if ($errors->has('phone'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="password">{{ __('dashboard.password') }}</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="{{__('dashboard.password')}}" value="{{ old('password') }}">
                                @if ($errors->has('password'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="password_confirmation">{{ __('dashboard.password_confirmation') }}</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                       placeholder="{{__('dashboard.password_confirmation')}}" value="{{ old('password_confirmation') }}">
                                @if ($errors->has('password_confirmation'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="national_id">{{ __('dashboard.national_id') }}</label>
                                <input type="text" class="form-control" id="national_id" name="national_id"
                                       placeholder="{{__('dashboard.national_id')}}" value="{{ old('national_id') }}">
                                @if ($errors->has('national_id'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('national_id') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="identity_number">{{ __('dashboard.identity_number') }}</label>
                                <input type="text" class="form-control" id="identity_number" name="identity_number"
                                       placeholder="{{__('dashboard.identity_number')}}" value="{{ old('identity_number') }}">
                                @if ($errors->has('identity_number'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('identity_number') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="address">{{ __('dashboard.address') }}</label>
                                <textarea class="form-control" id="address" name="address"
                                          placeholder="{{__('dashboard.address')}}">{{ old('address') }}</textarea>
                                @if ($errors->has('address'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('address') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="driving_license">{{ __('dashboard.driving_license') }}</label>
                                <input type="text" class="form-control" id="driving_license" name="driving_license"
                                       placeholder="{{__('dashboard.driving_license')}}" value="{{ old('driving_license') }}">
                                @if ($errors->has('driving_license'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('driving_license') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_license">{{ __('dashboard.car_license') }}</label>
                                <input type="text" class="form-control" id="car_license" name="car_license"
                                       placeholder="{{__('dashboard.car_license')}}" value="{{ old('car_license') }}">
                                @if ($errors->has('car_license'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('car_license') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_model">{{ __('dashboard.car_model') }}</label>
                                <input type="text" class="form-control" id="car_model" name="car_model"
                                       placeholder="{{__('dashboard.car_model')}}" value="{{ old('car_model') }}">
                                @if ($errors->has('car_model'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('car_model') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_brand">{{ __('dashboard.car_brand') }}</label>
                                <input type="text" class="form-control" id="car_brand" name="car_brand"
                                       placeholder="{{__('dashboard.car_brand')}}" value="{{ old('car_brand') }}">
                                @if ($errors->has('car_brand'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('car_brand') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_color">{{ __('dashboard.car_color') }}</label>
                                <input type="text" class="form-control" id="car_color" name="car_color"
                                       placeholder="{{__('dashboard.car_color')}}" value="{{ old('car_color') }}">
                                @if ($errors->has('car_color'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('car_color') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_plate_number">{{ __('dashboard.car_plate_number') }}</label>
                                <input type="text" class="form-control" id="car_plate_number" name="car_plate_number"
                                       placeholder="{{__('dashboard.car_plate_number')}}" value="{{ old('car_plate_number') }}">
                                @if ($errors->has('car_plate_number'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('car_plate_number') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="is_active">{{ __('dashboard.is_active') }}</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option value="1">{{ __('dashboard.active') }}</option>
                                    <option value="0">{{ __('dashboard.inactive') }}</option>
                                </select>
                                @if ($errors->has('is_active'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('is_active') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image">{{ __('dashboard.image') }}</label>
                                <input type="file" class="form-control" id="image" name="image"
                                       placeholder="{{__('dashboard.image')}}" value="{{ old('image') }}">
                                @if ($errors->has('image'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('image') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image_car">{{ __('dashboard.image_car') }}</label>
                                <input type="file" class="form-control" id="image_car" name="image_car"
                                       placeholder="{{__('dashboard.image_car')}}" value="{{ old('image_car') }}">
                                @if ($errors->has('image_car'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('image_car') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image_license">{{ __('dashboard.image_license') }}</label>
                                <input type="file" class="form-control" id="image_license" name="image_license"
                                       placeholder="{{__('dashboard.image_license')}}" value="{{ old('image_license') }}">
                                @if ($errors->has('image_license'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('image_license') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image_identity">{{ __('dashboard.image_identity') }}</label>
                                <input type="file" class="form-control" id="image_identity" name="image_identity"
                                       placeholder="{{__('dashboard.image_identity')}}" value="{{ old('image_identity') }}">
                                @if ($errors->has('image_identity'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('image_identity') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-6 d-flex justify-content-between"
                                 style="margin-top: 20px;text-align: center">
                                <!-- button back -->
                                <a href="{{ route('admin.drivers.index') }}" class="btn btn-danger">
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
        $(document).ready(function () {
            $('.ckeditor').ckeditor();
        });
    </script>
@endpush
