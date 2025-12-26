@extends('layouts.admin.app')
@section('title', __('dashboard.create_coupon'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.create_coupon') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.coupons.index') }}">{{ __('dashboard.all_coupons') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.create_coupon') }}</li>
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
                <h3 class="block-title">{{ __('dashboard.create_coupon') }}</h3>
            </div>
            <div class="block-content">
                <form action="{{ route('admin.coupons.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <!-- Basic Elements -->
                    <h2 class="content-heading pt-0">{{ __('dashboard.create') }}</h2>
                    <div class="row push">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="code" class="required">{{ __('dashboard.code') }}</label>
                                <input type="text" class="form-control" id="code" name="code" value="{{ old('code') }}"
                                       placeholder="{{ __('dashboard.code') }}" required>
                                @error('code')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="value" class="required">{{ __('dashboard.value') }}</label>
                                <input type="number" class="form-control" id="value" name="value"
                                       value="{{ old('value') }}"
                                       placeholder="{{ __('dashboard.value') }}" required>
                                @error('value')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group" id="percentage">
                                <label for="percentage">{{ __('dashboard.percentage') }}</label>
                                <input type="number" class="form-control" id="percentage" name="percentage"
                                       value="{{ old('percentage') }}" placeholder="{{ __('dashboard.percentage') }}">
                                @error('percentage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="max_use" class="required">{{ __('dashboard.max_use') }}</label>
                                <input type="number" class="form-control" id="max_use" name="max_use"
                                       value="{{ old('max_use') }}" placeholder="{{ __('dashboard.max_use') }}"
                                       required>
                                @error('max_use')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="max_use_user" class="required">{{ __('dashboard.max_use_user') }}</label>
                                <input type="number" class="form-control" id="max_use_user" name="max_use_user"
                                       value="{{ old('max_use_user') }}"
                                       placeholder="{{ __('dashboard.max_use_user') }}"
                                       required>
                                @error('max_use_user')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="start_date" class="required">{{ __('dashboard.start_date') }}</label>
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                       value="{{ old('start_date') }}" placeholder="{{ __('dashboard.start_date') }}"
                                       required>
                                @error('start_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="end_date" class="required">{{ __('dashboard.end_date') }}</label>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                       value="{{ old('end_date') }}" placeholder="{{ __('dashboard.end_date') }}"
                                       required>
                                @error('end_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="status" class="required">{{ __('dashboard.status') }}</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="1">{{ __('dashboard.active') }}</option>
                                    <option value="0">{{ __('dashboard.inactive') }}</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="description">{{ __('dashboard.description') }}</label>
                                <textarea class="form-control ckeditor" id="description" name="description"
                                          placeholder="{{ __('dashboard.description') }}">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-6 d-flex justify-content-between"
                                 style="margin-top: 20px;text-align: center">
                                <!-- button back -->
                                <a href="{{ route('admin.coupons.index') }}" class="btn btn-danger">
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

        // Show percentage field if the user select percentage coupon
        $('#percentage').hide();
        $('#value').change(function () {
            if ($(this).val() == 0) {
                $('#percentage').show();
            } else {
                $('#percentage').hide();
            }
        });

    </script>
@endpush
