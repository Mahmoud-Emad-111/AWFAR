@extends('layouts.admin.app')
@section('title', __('dashboard.edit_driver'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.edit_driver') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.drivers.index') }}">{{ __('dashboard.drivers') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.edit_driver') }}</li>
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
                <h3 class="block-title">{{ __('dashboard.edit_driver') }}</h3>
            </div>
            <div class="block-content">
                <form action="{{ route('admin.drivers.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                    <!-- Basic Elements -->
                    <h2 class="content-heading pt-0">{{ __('dashboard.edit') }}</h2>
                    <div class="row push">

                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label class="form-label required" for="full_name">{{ __('dashboard.full_name') }}</label>
                                <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ $driver->full_name }}">
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="email">{{ __('dashboard.email') }}</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ $driver->email }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="phone">{{ __('dashboard.phone') }}</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ $driver->phone }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="national_id">{{ __('dashboard.national_id') }}</label>
                                <input type="text" class="form-control @error('national_id') is-invalid @enderror" id="national_id" name="national_id" value="{{ $driver->national_id }}">
                                @error('national_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="identity_number">{{ __('dashboard.identity_number') }}</label>
                                <input type="text" class="form-control @error('identity_number') is-invalid @enderror" id="identity_number" name="identity_number" value="{{ $driver->identity_number }}">
                                @error('identity_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="address">{{ __('dashboard.address') }}</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address">{!! $driver->address !!}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="driving_license">{{ __('dashboard.driving_license') }}</label>
                                <input type="text" class="form-control @error('driving_license') is-invalid @enderror" id="driving_license" name="driving_license" value="{{ $driver->driving_license }}">
                                @error('driving_license')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_license">{{ __('dashboard.car_license') }}</label>
                                <input type="text" class="form-control @error('car_license') is-invalid @enderror" id="car_license" name="car_license" value="{{ $driver->car_license }}">
                                @error('car_license')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_model">{{ __('dashboard.car_model') }}</label>
                                <input type="text" class="form-control @error('car_model') is-invalid @enderror" id="car_model" name="car_model" value="{{ $driver->car_model }}">
                                @error('car_model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_brand">{{ __('dashboard.car_brand') }}</label>
                                <input type="text" class="form-control @error('car_brand') is-invalid @enderror" id="car_brand" name="car_brand" value="{{ $driver->car_brand }}">
                                @error('car_brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_color">{{ __('dashboard.car_color') }}</label>
                                <input type="text" class="form-control @error('car_color') is-invalid @enderror" id="car_color" name="car_color" value="{{ $driver->car_color }}">
                                @error('car_color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="car_plate_number">{{ __('dashboard.car_plate_number') }}</label>
                                <input type="text" class="form-control @error('car_plate_number') is-invalid @enderror" id="car_plate_number" name="car_plate_number" value="{{ $driver->car_plate_number }}">
                                @error('car_plate_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="is_active">{{ __('dashboard.is_active') }}</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option value="1" {{ $driver->status == 'active' ? 'selected' : '' }}>{{ __('dashboard.active') }}</option>
                                    <option value="0" {{ $driver->status == 'inactive' ? 'selected' : '' }}>{{ __('dashboard.inactive') }}</option>

                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image">{{ __('dashboard.image') }}</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    @foreach($driver->media as $media)
                                        @if($media->name == 'image')
                                            <img src="{{ asset('storage/app/public/'.$media->path) }}" alt="image" style="width: 100px; height: 100px;">
                                        @endif
                                    @endforeach
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image_car">{{ __('dashboard.image_car') }}</label>
                                <input type="file" class="form-control @error('image_car') is-invalid @enderror" id="image_car" name="image_car">
                                @error('image_car')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    @foreach($driver->media as $media)
                                        @if($media->name == 'image_car')
                                            <img src="{{ asset('storage/app/public/'.$media->path) }}" alt="image_car" style="width: 100px; height: 100px;">
                                        @endif
                                    @endforeach
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image_license">{{ __('dashboard.image_license') }}</label>
                                <input type="file" class="form-control @error('image_license') is-invalid @enderror" id="image_license" name="image_license">
                                @error('image_license')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    @foreach($driver->media as $media)
                                        @if($media->name == 'image_license')
                                            <img src="{{ asset('storage/app/public/'.$media->path) }}" alt="image_license" style="width: 100px; height: 100px;">
                                        @endif
                                    @endforeach
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image_identity">{{ __('dashboard.image_identity') }}</label>
                                <input type="file" class="form-control @error('image_identity') is-invalid @enderror" id="image_identity" name="image_identity">
                                @error('image_identity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    @foreach($driver->media as $media)
                                        @if($media->name == 'image_identity')
                                            <img src="{{ asset('storage/app/public/'.$media->path) }}" alt="image_identity" style="width: 100px; height: 100px;">
                                        @endif
                                    @endforeach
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
