@extends('layouts.admin.app')
@section('title', __('dashboard.all_contacts'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.contacts') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.contacts') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">
                @can('create_contact')
                    <a class="btn btn-outline-success m-2" href="{{ route('admin.contacts.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_contact') }}</a>
                @endcan
                <thead>
                    <tr>
                        <th class="text-center" style="width: 80px;">#</th>
                        <th class="text-center">{{ __('dashboard.name') }}</th>
                        <th class="text-center">{{ __('dashboard.email') }}</th>
                        <th class="text-center">{{ __('dashboard.phone') }}</th>
                        <th class="text-center">{{ __('dashboard.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contacts as $contact)
                        <tr>
                            <td class="text-center">{{ $contact->id }}</td>

                            <td class="text-center">{{ $contact->name }}</td>
                            <td class="text-center">{{ $contact->email }}</td>
                            <td class="text-center">{{ $contact->phone }}</td>
                            <td class="text-center" style="display: flex;justify-content: center;">
                                @can('show_contact')
                                    <button class="btn btn-primary" style="margin: 0 5px">
                                        <a href="{{ route('admin.contacts.show', [$contact->id]) }}"
                                            class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                            data-original-title="Show contact">
                                            <i class="fa fa-eye"></i>
                                        </a></button>
                                @endcan
                                @can('delete_contact')
                                    <form action="{{ route('admin.contacts.destroy', [$contact->id]) }}" method="post"
                                        style="display: inline-block">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}
                                        <button class="btn btn-primary" type="submit">
                                            <a href="#" class="text-white font-weight-bold text-xs"
                                                data-toggle="tooltip" data-original-title="Delete contact">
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
