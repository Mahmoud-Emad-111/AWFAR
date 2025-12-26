@extends('layouts.admin.app')
@section('title', __('dashboard.create_invoice'))
@section('content')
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
                <h3 class="block-title">{{ __('dashboard.create_client') }}</h3>
            </div>
            <div class="block-content">
                <form action="{{ route('admin.clients.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <!-- Basic Elements -->
                    <h2 class="content-heading pt-0">{{ __('dashboard.create') }}</h2>
                    <div class="row push">
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label class="form-label required" for="first_name">{{ __('dashboard.first_name') }}</label>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                       placeholder="{{ __('dashboard.first_name') }}" value="{{ old('first_name') }}">
                                @if ($errors->has('first_name'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('first_name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="last_name">{{ __('dashboard.last_name') }}</label>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                       placeholder="{{ __('dashboard.last_name') }}" value="{{ old('last_name') }}">
                                @if ($errors->has('last_name'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('last_name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label required" for="email">{{ __('dashboard.email') }}</label>
                                <input type="text" class="form-control" id="email" name="email"
                                       placeholder="{{ __('dashboard.email') }}" value="{{ old('email') }}">
                                @if ($errors->has('email'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label required" for="phone">{{ __('dashboard.phone') }}</label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                       placeholder="{{ __('dashboard.phone') }} " value="{{ old('phone') }}">
                                @if ($errors->has('phone'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label required" for="password">{{ __('dashboard.password') }}</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="{{ __('dashboard.password') }}" value="{{ old('password') }}">
                                @if ($errors->has('password'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label required"
                                       for="password_confirmation">{{ __('dashboard.password_confirmation') }}</label>
                                <input type="password" class="form-control" id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="{{ __('dashboard.password_confirmation') }}" value="{{ old('password_confirmation') }}">
                                @if ($errors->has('password_confirmation'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label required" for="address">{{ __('dashboard.address') }}</label>
                                <textarea type="text" class="form-control ckeditor" id="address" name="address"
                                          placeholder="Address Input">{{ old('address') }}</textarea>
                                @if ($errors->has('address'))
                                    <span class="text-danger invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('address') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image">{{ __('dashboard.image') }}</label>
                                <input type="file" class="form-control" id="image" name="image"
                                       placeholder="image Input" accept="image/jpeg,image/jpg,image/png">
                                @if ($errors->has('image'))
                                    <span class="text-danger invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('image') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="is_active">{{ __('dashboard.is_active') }}</label>
                                <select class="form-select" id="is_active" name="is_active">
                                    <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>
                                        {{ __('dashboard.active') }}
                                    </option>
                                    <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>
                                        {{ __('dashboard.inactive') }}
                                    </option>
                                </select>
                                @if ($errors->has('is_active'))
                                    <span class="text-danger invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('is_active') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="birth_date">{{ __('dashboard.birth_date') }}</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date"
                                       placeholder="{{ __('dashboard.birth_date') }}" value="{{ old('birth_date') }}">
                                @if ($errors->has('birth_date'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('birth_date') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-6 d-flex justify-content-between"
                                 style="margin-top: 20px;text-align: center">
                                <!-- button back -->
                                <a href="{{ route('admin.clients.index') }}" class="btn btn-danger">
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
