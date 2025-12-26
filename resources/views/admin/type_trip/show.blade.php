@extends('layouts.admin.app')
@section('title', __('dashboard.show_type_trip'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.show_type_trip') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.type_trips.index') }}">{{ __('dashboard.type_trips') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.show_type_trip') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div class="block-content block-content-full">
            <table class="table table-bordered table-striped table-vcenter">
                <thead>

                <tr>
                    <th class="text-center">{{ __('dashboard.image') }}</th>
                    <td class="text-center">
                        @foreach($type_trip->media as $media)
                            <img src="{{ asset('storage/'.$media->path) }}" alt="{{ $media->file_name }}"
                                 style="width: 100px; height: 100px;">
                        @endforeach
                    </td>
                </tr>

                <tr>
                    <th class="text-center">{{ __('dashboard.name') }}</th>
                    <td class="text-center">
                        {{ $type_trip->data->where('lang_id', $lang_id)->first() != null?
                             $type_trip->data->where('lang_id', $lang_id)->first()->name :
                             $type_trip->data->first()->name }}
                    </td>
                </tr>

                <tr>
                    <th class="text-center">{{ __('dashboard.price') }}</th>
                    <td class="text-center">{{ $type_trip->price }}</td>
                </tr>

                <tr>
                    <th class="text-center">{{ __('dashboard.is_active') }}</th>
                    <td class="text-center">
                        @if ($type_trip->is_active == 1)
                            <span class="badge badge-pill bg-primary">{{ __('dashboard.active') }}</span>
                        @else
                            <span class="badge badge-pill bg-danger">{{ __('dashboard.inactive') }}</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th class="text-center">{{ __('dashboard.description') }}</th>
                    <td class="text-center">{!! $type_trip->data->where('lang_id', $lang_id)->first() != null?
                             $type_trip->data->where('lang_id', $lang_id)->first()->description :
                             $type_trip->data->first()->description  !!}</td>
                </tr>

                <tr>
                    <th class="text-center">{{ __('dashboard.created_at') }}</th>
                    <td class="text-center">{{ date('Y-m-d', strtotime($type_trip->created_at)) }}</td>

                </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
