@extends('layouts.admin.app')
@section('title', __('dashboard.edit_type_trip'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.edit_type_trip') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.type_trips.index') }}">{{ __('dashboard.type_trips') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.edit_type_trip') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Page Content -->
    <div class="content">
        <!-- Elements -->
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">{{ __('dashboard.edit_type_trip') }}</h3>
            </div>
            <div class="block-content">
                <form action="{{ route('admin.type_trips.update', $type_trip->id) }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                    <!-- Basic Elements -->
                    <h2 class="content-heading pt-0">{{ __('dashboard.edit') }}</h2>
                    <div class="row push">
                        <div class="col-lg-12">
                            @include('layouts.admin._message')
                            <div class="mb-4">
                                <label class="form-label" for="lang">{{ __('dashboard.change_lang') }}</label>
                                <select name="lang_id" id="lang_id" class="form-control">
                                    <option disabled value="">{{ __('dashboard.select_lang') }}</option>
                                    @foreach ($languages as $lang)
                                        <option value="{{ $lang->id }}"
                                            {{ $type_trip->data->first()->lang_id == $lang->id ? 'selected' : '' }}>
                                            {{ $lang->code }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('lang_id'))
                                    <span class="text-danger invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('lang_id') }}</strong>
                                    </span>
                                @endif
                            </div>


                            <div class="mb-4">
                                <label class="form-label" for="name">{{ __('dashboard.name') }}</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       placeholder="{{ __('dashboard.name') }}"
                                       value="  {{ $type_trip->data->where('lang_id', $lang_id)->first() != null?
                                               $type_trip->data->where('lang_id', $lang_id)->first()->name :
                                               $type_trip->data->first()->name }}">
                                @if ($errors->has('name'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="price">{{ __('dashboard.price') }}</label>
                                <input type="number" class="form-control" id="price" name="price"
                                       placeholder="{{ __('dashboard.price') }}"
                                       value="{{ $type_trip->price }}">
                                @if ($errors->has('price'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('price') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="is_active">{{ __('dashboard.is_active') }}</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option disabled selected>{{ __('dashboard.select_status') }}</option>
                                    <option value="1" {{ $type_trip->is_active == 1 ? 'selected' : '' }}>
                                        {{ __('dashboard.active') }}</option>
                                    <option value="0" {{ $type_trip->is_active == 0 ? 'selected' : '' }}>
                                        {{ __('dashboard.inactive') }}</option>
                                </select>
                                @if ($errors->has('is_active'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('is_active') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="description">{{ __('dashboard.description') }}</label>
                                <textarea class="form-control" id="description" name="description" placeholder="{{ __('dashboard.description') }}">
                                    {!! $type_trip->data->where('lang_id', $lang_id)->first() != null?
                                        $type_trip->data->where('lang_id', $lang_id)->first()->description :
                                        $type_trip->data->first()->description !!}
                                </textarea>
                                @if ($errors->has('description'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="image">{{ __('dashboard.image') }}</label>
                                <input type="file" class="form-control" id="image" name="image">
                                @if ($errors->has('image'))
                                    <span class="text-danger ">
                                        <strong>{{ $errors->first('image') }}</strong>
                                    </span>
                                @endif
                                @foreach($type_trip->media as $media)
                                    <img src="{{ asset('storage/'.$media->path) }}" alt="{{ $type_trip->data->first()->name }}" style="width: 100px; height: 100px;">
                                @endforeach
                            </div>

                            <div class="mb-6 d-flex justify-content-between"
                                 style="margin-top: 20px;text-align: center">
                                <!-- button back -->
                                <a href="{{ route('admin.type_trips.index') }}" class="btn btn-danger">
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
