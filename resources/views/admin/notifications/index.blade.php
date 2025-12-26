@extends('layouts.admin.app')
@section('title', __('dashboard.notifications'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.notifications') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.notifications') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
            @can('create_notification')
                    <a class="btn btn-outline-success m-2" href="{{ route('admin.notifications.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_notification') }}</a>
            @endcan
            @include('layouts.admin._message')
        </div>
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">

                <thead>
                    <tr>
                        <th class="text-center">{{ __('dashboard.id_number') }}</th>
                        <th class="text-center">{{ __('dashboard.notification_to') }}</th>
                        <th class="text-center">{{ __('dashboard.type') }}</th>
                        <th class="text-center w-50">{{ __('dashboard.title') }}</th>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                        <th class="text-center">{{ __('dashboard.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notifications as $notification)
                        <tr>
                            <td class="text-center">{{ $notification->id }}</td>

                            <td class="text-center">{{ $notification->notification_to }}</td>
                            <td class="text-center">
                                @if ($notification->type == 'client')
                                    <span class="badge badge-pill bg-success">{{ __('dashboard.client') }}</span>
                                @else
                                    <span class="badge badge-pill bg-primary">{{ __('dashboard.driver') }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $notification->title }}</td>
                            <td class="text-center">{{ date('Y-m-d', strtotime($notification->created_at)) }}</td>
                            <td class="text-center">
                                @can('show_notification')
                                    <button class="btn btn-primary" style="margin:0 5px">
                                        <a href="{{ route('admin.notifications.show', [$notification->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Show notification">
                                            <i class="fa fa-eye"></i>
                                        </a></button>
                                @endcan
                                @can('edit_notification')
                                    <button class="btn btn-primary" style="margin:0 5px">
                                        <a href="{{ route('admin.notifications.edit', [$notification->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Edit notification">
                                            <i class="fa fa-edit"></i>
                                        </a></button>
                                @endcan
                                @can('delete_notification')
                                    <form action="{{ route('admin.notifications.destroy', [$notification->id]) }}" method="post"
                                        style="display: inline-block">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}
                                        <button class="btn btn-primary" style="margin:0 5px" type="submit">
                                            <a href="#" class="text-white font-weight-bold text-xs"
                                                data-toggle="tooltip" data-original-title="Delete notification">
                                                <i class="fa fa-trash"></i>
                                            </a></button>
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
