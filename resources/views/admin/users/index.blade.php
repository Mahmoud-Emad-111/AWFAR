@extends('layouts.admin.app')
@section('title', 'Users')
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.users') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.all_users') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
        @can('create_user')
                    <a class="btn btn-outline-success m-2"
                       href="{{ route('admin.users.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_user') }}</a>
                @endcan
                @include('layouts.admin._message')
        </div>
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">

                <thead>
                <tr>
                    <th class="text-center" style="width: 80px;">#</th>
                    <th class="text-center">{{ __('dashboard.image') }}</th>
                    <th class="text-center">{{ __('dashboard.first_name') }}</th>
                    <th class="text-center">{{ __('dashboard.last_name') }}</th>
                    <th class="text-center">{{ __('dashboard.user_name') }}</th>
                    <th class="text-center">{{ __('dashboard.email') }}</th>
                    <th class="text-center">{{ __('dashboard.created_at') }}</th>
                    <th class="text-center">{{ __('dashboard.action') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="text-center">{{ $user->id }}</td>
                        <td class="text-center">
                            @foreach($user->media as $media)
                                <img src="{{ asset("storage/app/public/" . $media->path) }}" width="100px" height="100px"
                                     alt="User Image">
                            @endforeach
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.users.show', [$user->id]) }}">{{ $user->first_name }}</a>
                        </td>
                        <td class="text-center">{{ $user->last_name }}</td>
                        <td class="text-center">{{ $user->user_name }}</td>
                        <td class="text-center">{{ $user->email }}</td>
                        <td class="text-center">{{ date($user->created_at) }}</td>
                        <td class="text-center" style="display: flex;">
                            @can('show_user')
                                <button class="btn btn-primary">
                                    <a href="{{ route('admin.users.show', [$user->id]) }}"
                                       class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                       data-original-title="Show user">
                                        <i class="fa fa-eye"></i>
                                    </a></button>
                            @endcan
                            @can('edit_user')
                                <button class="btn btn-primary" style="margin: 0 5px">
                                    <a href="{{ route('admin.users.edit', [$user->id]) }}"
                                       class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                       data-original-title="Edit user">
                                        <i class="fa fa-edit"></i>
                                    </a></button>
                            @endcan
                            @can('delete_user')
                                <form action="{{ route('admin.users.destroy', [$user->id]) }}" method="post"
                                      style="display: inline-block">
                                    {{ csrf_field() }}
                                    {{ method_field('delete') }}
                                    <button class="btn btn-primary" type="submit">
                                        <a href="#" class="text-white font-weight-bold text-xs"
                                           data-toggle="tooltip" data-original-title="Delete user">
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
