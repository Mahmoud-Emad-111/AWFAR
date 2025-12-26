@extends('layouts.admin.app')
@section('title' , __('dashboard.show_slider'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.show_slider') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.sliders.index') }}">{{ __('dashboard.sliders') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.show_slider') }}</li>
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
                            @foreach($slider->media as $media)
                                <img src="{{ asset('storage/' . $media->path) }}" alt="{{ $slider->data->first()->title }}"
                                     width="100px" height="100px" class="img-thumbnail" style="margin: 10px"/>
                            @endforeach
                        </td>
                    <tr>
                        <th class="text-center">{{ __('dashboard.title') }}</th>
                        <td class="text-center">
                            {{ $slider->data->where('lang_id', $lang_id)->first() != null?
                                $slider->data->where('lang_id', $lang_id)->first()->title :
                                $slider->data->first()->title }}
                        </td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.description') }}</th>
                        <td class="text-center">
                            {!! $slider->data->where('lang_id', $lang_id)->first() != null?
                                $slider->data->where('lang_id', $lang_id)->first()->description :
                                $slider->data->first()->description !!}
                        </td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.status') }}</th>
                        @if ($slider->status == 1)
                            <td class="text-center">
                                <span class="badge badge-pill bg-success">{{ __('dashboard.active') }}</span>
                            </td>
                        @else
                            <td class="text-center">
                                <span class="badge badge-pill bg-danger">{{ __('dashboard.inactive') }}</span>
                            </td>
                        @endif
                    <tr>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                        <td class="text-center">{{ date('Y-m-d', strtotime($slider->created_at)) }}</td>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
