@extends('layouts.admin.app')
@section('title', __('dashboard.create_notification'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.create_notification') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.notifications.index') }}">{{ __('dashboard.notifications') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.create_notification') }}</li>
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
            <textarea name="" id="" cols="30" rows="10"></textarea>

            <div class="block-content">
                <form action="{{ route('admin.notifications.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <!-- Basic Elements -->
                    <h2 class="content-heading pt-0">{{ __('dashboard.create') }}</h2>
                    <div class="row push">
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label class="form-label required" for="title">{{ __('dashboard.title') }}</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                    name="title" placeholder="{{ __('dashboard.title') }}" value="{{ old('title') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label required" for="body">{{ __('dashboard.body') }}</label>
                                <textarea class="ckeditor form-control @error('body') is-invalid @enderror" id="body"
                                    name="body" placeholder="{{ __('dashboard.body') }}"
                                    rows="4">{{ old('body') }}</textarea>
                                @error('body')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label required" for="type">{{ __('dashboard.type') }}</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type">
                                    <option value="0">{{ __('dashboard.select_type') }}</option>
                                    <option value="1" {{ old('type') == 1 ? 'selected' : '' }}>
                                        {{ __('dashboard.client') }}</option>
                                    <option value="2" {{ old('type') == 2 ? 'selected' : '' }}>
                                        {{ __('dashboard.driver') }}</option>
                                </select>
                                @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4" style="display: none" id="client_id_div">
                                <label class="form-label required" for="client_id">{{ __('dashboard.client') }}</label>

                                <select class="form-select @error('client_id') is-invalid @enderror" id="client_id"
                                    name="client_id">
                                    <option value="">{{ __('dashboard.select_client') }}</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                            {{ $client->full_name }}</option>
                                    @endforeach
                                </select>

                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4" style="display: none" id="driver_id_div">
                                <label class="form-label required" for="driver_id">{{ __('dashboard.driver') }}</label>

                                <select class="form-select  id="driver_id"
                                    name="driver_id">
                                    <option value="">{{ __('dashboard.select_driver') }}</option>
                                    @foreach ($drivers as $driver)
                                        <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                            {{ $driver->full_name}}</option>
                                    @endforeach
                                </select>


                            </div>
                            <div class="mb-6 d-flex justify-content-between"
                                 style="margin-top: 20px;text-align: center">
                                <!-- button back -->
                                <a href="{{ route('admin.notifications.index') }}" class="btn btn-danger">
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
        //when type change show client or driver select
        $('#type').change(function () {
            if ($(this).val() == 1) {
                $('#client_id_div').show();
                $('#driver_id_div').hide();
            } else if ($(this).val() == 2) {
                $('#client_id_div').hide();
                $('#driver_id_div').show();
            } else {
                $('#client_id_div').hide();
                $('#driver_id_div').hide();
            }
        });
    </script>
@endpush
