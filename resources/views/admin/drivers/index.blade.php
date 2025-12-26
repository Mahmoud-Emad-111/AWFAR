@extends('layouts.admin.app')
@section('title', __('dashboard.drivers'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.drivers') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.all_drivers') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
            @can('create_driver')
                <a class="btn btn-outline-success m-2" href="{{ route('admin.drivers.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_driver') }}</a>
            @endcan
            @include('layouts.admin._message')
        </div>
        <div class="block-content block-content-full">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">
                    <thead>
                        <tr>
                            <th class="text-center">{{ __('dashboard.id_number') }}</th>
                            <th class="text-center">{{ __('dashboard.full_name') }}</th>
                            <th class="text-center">{{ __('dashboard.email') }}</th>
                            <th class="text-center">{{ __('dashboard.phone') }}</th>
                            <th class="text-center">{{ __('dashboard.car_mode') }}</th>
                            <th class="text-center">{{ __('dashboard.status') }}</th>
                            <th class="text-center">{{ __('dashboard.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($drivers as $driver)
                            <tr>
                                <td class="text-center">{{ $driver->id }}</td>
                                <td class="text-center">{{ $driver->full_name }}</td>
                                <td class="text-center">{{ $driver->email }}</td>
                                <td class="text-center">{{ $driver->phone }}</td>
                                <td class="text-center">
                                    @if ($driver->car_mode == true)
                                        <span class="badge bg-success">{{ __('dashboard.air_conditioned') }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ __('dashboard.non_air_conditioned') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($driver->status == 'active')
                                        <span class="badge bg-success">{{ __('dashboard.active') }}</span>
                                    @elseif ($driver->status == 'inactive')
                                        <span class="badge bg-primary">{{ __('dashboard.inactive') }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ __('dashboard.blocked') }}</span>
                                    @endif
                                </td>
                                <td class="text-center" style="display: flex;">
                                    @can('show_driver')
                                        <button class="btn btn-primary" style="margin:0 5px;">
                                            <a href="{{ route('admin.drivers.show', [$driver->id]) }}"
                                                class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                                data-original-title="Show user">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </button>
                                    @endcan
                                    @can('edit_driver')
                                        <button class="btn btn-primary" style="margin:0 5px;">
                                            <a href="{{ route('admin.drivers.edit', [$driver->id]) }}"
                                                class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                                data-original-title="Edit user">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </button>
                                    @endcan
                                    @can('delete_driver')
                                        <form action="{{ route('admin.drivers.destroy', [$driver->id]) }}" method="post"
                                            style="display: inline-block">
                                            @csrf
                                            {{ method_field('delete') }}
                                            <button class="btn btn-primary" style="margin:0 5px;" type="submit">
                                                <a href="#" class="text-white font-weight-bold text-xs"
                                                    data-toggle="tooltip" data-original-title="Delete user">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </button>
                                        @endcan
                                    </form><!-- end of form -->
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- END Dynamic Table with Export Buttons -->
    @endsection
