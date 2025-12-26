@extends('layouts.admin.app')
@section('title', __('dashboard.show_user'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.show_user') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.users.index') }}">{{ __('dashboard.users') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.show_user') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <table class="table table-bordered table-striped table-vcenter">
                <thead>
                <tr>
                    <th class="text-center">{{ __('dashboard.image') }}</th>
                    <td class="text-center">
                        @foreach ($user->media as $media)
                            <img src="{{ asset("storage/app/public/" . $media->path) }}" width="100px" height="100px"
                                 alt="{{ $user->first_name }}" class="img-thumbnail" style="margin: 10px"/>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.first_name') }}</th>
                    <td class="text-center">{{ $user->first_name }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.last_name') }}</th>
                    <td class="text-center">{{ $user->last_name }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.user_name') }}</th>
                    <td class="text-center">{{ $user->user_name }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.email') }}</th>
                    <td class="text-center">{{ $user->email }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.birth_date') }}</th>
                    <td class="text-center">{{ date($user->birth_date)  }}</td>
                </tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.status') }}</th>
                    @if ($user->status == 1)
                        <td class="text-center">
                            <span class="badge badge-pill bg-success">{{ __('dashboard.active') }}</span>
                        </td>
                    @else
                        <td class="text-center">
                            <span class="badge badge-pill bg-danger">{{ __('dashboard.inactive') }}</span>
                        </td>
                @endif
                <tr>
                <tr>
                    <th class="text-center">{{ __('dashboard.created_at') }}</th>
                    <td class="text-center">{{ date($user->created_at) }}</td>
                </tr>
                </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
