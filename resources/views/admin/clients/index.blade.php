@extends('layouts.admin.app')
@section('title', __('dashboard.all_clients'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.all_clients') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.clients') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
            @can('create_client')
                <a class="btn btn-outline-success m-2" href="{{ route('admin.clients.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_client') }}</a>
            @endcan
            @include('layouts.admin._message')
        </div>
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">

                    <thead>
                        <tr>
                            <th class="text-center" >{{ __('dashboard.id_number') }}</th>
                            <th class="text-center">{{ __('dashboard.full_name') }}</th>
                            <th class="text-center">{{ __('dashboard.email') }}</th>
                            <th class="text-center">{{ __('dashboard.phone') }}</th>
                            <th class="text-center">{{ __('dashboard.is_active') }}</th>
                            <th class="text-center">{{ __('dashboard.address') }}</th>
                            <th class="text-center">{{ __('dashboard.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clients as $client)
                            <tr>
                                <td class="text-center">{{ $client->id }}</td>

                                <td class="text-center">{{ $client->full_name }}</td>
                                <td class="text-center">{{ $client->email }}</td>
                                <td class="text-center">{{ $client->phone }}</td>
                                <td class="text-center">
                                    @if ($client->is_active == 1)
                                        <span class="badge badge-pill bg-success">{{ __('dashboard.active') }}</span>
                                    @else
                                        <s class="badge badge-pill bg-primary">{{ __('dashboard.inactive') }}</s>
                                    @endif
                                </td>
                                <td class="text-center">{{ $client->address }}</td>
                                <td class="text-center" style="display: flex;">
                                    @can('show_client')
                                        <button class="btn btn-primary" style="margin:0 5px">
                                            <a href="{{ route('admin.clients.show', [$client->id]) }}"
                                                class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                                data-original-title="Show client">
                                                <i class="fa fa-eye"></i>
                                            </a></button>
                                    @endcan
                                    @can('edit_client')
                                        <button class="btn btn-primary" style="margin:0 5px">
                                            <a href="{{ route('admin.clients.edit', [$client->id]) }}"
                                                class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                                data-original-title="Edit client">
                                                <i class="fa fa-edit"></i>
                                            </a></button>
                                    @endcan
                                    @can('delete_client')
                                        <form action="{{ route('admin.clients.destroy', [$client->id]) }}" method="post"
                                            style="display: inline-block">
                                            @csrf
                                            {{ method_field('delete') }}
                                            <button class="btn btn-primary" style="margin:0 5px" type="submit">
                                                <a href="#" class="text-white font-weight-bold text-xs"
                                                    data-toggle="tooltip" data-original-title="Delete client">
                                                    <i class="fa fa-trash"></i>
                                                </a></button>
                                        </form><!-- end of form -->
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- END Dynamic Table with Export Buttons -->
    @endsection
