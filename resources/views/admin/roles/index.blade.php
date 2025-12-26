@extends('layouts.admin.app')
@section('title', __('dashboard.roles'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.roles') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.roles') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
        @can('create_role')
                    <a class="btn btn-outline-success m-2" href="{{ route('admin.roles.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_roles') }}</a>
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
                        <th class="text-center">{{ __('dashboard.name') }}</th>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                        <th class="text-center">{{ __('dashboard.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td class="text-center">{{ $role->id }}</td>
                            <td class="fw-semibold">
                                <a href="#">{{ $role->name }}</a>
                            </td>
                            <td class="d-none d-sm-table-cell">{{ date($role->created_at) }}</td>
                            <td class="text-center" style="display:flex;justify-content:center">
                                {{-- <button class="btn btn-success">
                                    <a href="{{ route('admin.roles.show', [$role->id]) }}"
                                        class="text-secondary font-weight-bold text-xs" data-toggle="tooltip"
                                        data-original-title="Show role">
                                        <i class="fa fa-eye"></i>
                                    </a></button> --}}
                                @can('edit_role')
                                    <button class="btn btn-primary" style="margin: 0 5px">
                                        <a href="{{ route('admin.roles.edit', [$role->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Edit role">
                                            <i class="fa fa-edit"></i>
                                        </a></button>
                                @endcan
                                @can('delete_role')
                                    <form action="{{ route('admin.roles.destroy', [$role->id]) }}" method="post"
                                        style="display: inline-block">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}
                                        <button class="btn btn-primary" style="margin: 0 5px" type="submit">
                                            <a href="#" class="text-white font-weight-bold text-xs"
                                                data-toggle="tooltip" data-original-title="Delete role">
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
