@extends('layouts.admin.app')
@section('title', __('dashboard.all_contacts'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.show_contact') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.contacts.index') }}">{{ __('dashboard.contacts') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.show_contact') }}</li>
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
                        <th class="text-center">{{ __('dashboard.name') }}</th>
                        <td class="text-center">{{ $contact->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.email') }}</th>
                        <td class="text-center">{{ $contact->email }}</td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.phone') }}</th>
                        <td class="text-center">{{ $contact->phone }}</td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.subject') }}</th>
                        <td class="text-center">{{ $contact->subject }}</td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.message') }}</th>
                        <td class="text-center">{{ $contact->message }}</td>
                    </tr>
                    <tr>
                        <th class="text-center">{{ __('dashboard.created_at') }}</th>
                        <td class="text-center">{{ date('Y-m-d', strtotime($contact->created_at)) }}</td>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- END Dynamic Table with Export Buttons -->
@endsection
