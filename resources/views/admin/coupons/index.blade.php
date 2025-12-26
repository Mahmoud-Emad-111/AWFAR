@extends('layouts.admin.app')
@section('title', __('dashboard.all_coupons'))
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.all_coupons') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.all_coupons') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <div class="block block-rounded">
        <div style="margin: 10px 10px 0 0;">
            @can('create_coupon')
                <a class="btn btn-outline-success m-2" href="{{ route('admin.coupons.create') }}"><i class="fa fa-plus"></i> {{ __('dashboard.add_coupon') }}</a>
            @endcan
            @include('layouts.admin._message')
        </div>
        <div class="block-content block-content-full">
            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">

                <thead>
                    <tr>
                        <th class="text-center" style="width: 80px;">{{ __('dashboard.id_number') }}</th>
                        <th class="text-center">{{ __('dashboard.code') }}</th>
                        <th class="text-center">{{ __('dashboard.value') }}</th>
                        <th class="text-center">{{ __('dashboard.percentage') }}</th>
                        <th class="text-center">{{ __('dashboard.max_use') }}</th>
                        <th class="text-center">{{ __('dashboard.max_use_user') }}</th>
                        <th class="text-center">{{ __('dashboard.status') }}</th>
                        <th class="text-center">{{ __('dashboard.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td class="text-center">{{ $coupon->id }}</td>

                            <td class="text-center">{{ $coupon->code }}</td>
                            <td class="text-center">{{ $coupon->value }}</td>
                            <td class="text-center">{{ $coupon->precentage }}</td>
                            <td class="text-center">{{ $coupon->max_use }}</td>
                            <td class="text-center">{{ $coupon->max_use_user }}</td>
                            <td class="text-center">
                                @if ($coupon->status == 1)
                                    <span class="badge bg-success">{{ __('dashboard.active') }}</span>
                                @else
                                    <span class="badge bg-primary">{{ __('dashboard.inactive') }}</span>
                                @endif
                            </td>
                            <td class="text-center" style="display: flex;">
                                @can('show_coupon')
                                    <button class="btn btn-primary" style="margin:0 5px;">
                                        <a href="{{ route('admin.invoices.show', [$coupon->id]) }}"
                                           class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                           data-original-title="Show coupon">
                                            <i class="fa fa-eye"></i>
                                        </a></button>
                                @endcan
                                @can('edit_coupon')
                                    <button class="btn btn-primary" style="margin:0 5px;">
                                        <a href="{{ route('admin.invoices.edit', [$coupon->id]) }}"
                                           class="text-white font-weight-bold text-xs" data-toggle="tooltip"
                                           data-original-title="Edit coupon">
                                            <i class="fa fa-edit"></i>
                                        </a></button>
                                @endcan
                                @can('delete_coupon')
                                    <form action="{{ route('admin.invoices.destroy', [$coupon->id]) }}" method="post"
                                          style="display: inline-block">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}
                                        <button class="btn btn-primary" style="margin:0 5px" type="submit">
                                            <a href="#" class="text-white font-weight-bold text-xs"
                                               data-toggle="tooltip" data-original-title="Delete coupon">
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
