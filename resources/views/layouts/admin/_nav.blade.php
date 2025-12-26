<nav id="sidebar" aria-label="Main Navigation">
    <!-- Side Header -->
    @php
        $setting = \App\Models\Setting::first();
    @endphp
    {{-- <div class="bg-header-dark"> --}}
    <div >
        <div class="content-header bg-white-5">
            <!-- Logo -->
            <a class="fw-semibold text-white tracking-wide" href="{{ route('admin.home') }}">
                <span class="smini-visible">
                    D<span class="opacity-75">x</span>
                </span>
                <span class="smini-hidden">
                    @foreach($setting->media as $media)
                        @if($media->name  == 'logo')
                            <img class="img-fluid" src="{{ asset('storage/'.$media->path) }}" alt="{{ $media->name }}"
                                 style="width: 100px;height: 100px"/>
                        @endif
                    @endforeach
                </span>
            </a>
            <!-- END Logo -->

            <!-- Options -->
            <div>
                <!-- Close Sidebar, Visible only on mobile screens -->
                <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                <button type="button" class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout"
                        data-action="sidebar_close">
                    <i class="fa fa-times-circle"></i>
                </button>
                <!-- END Close Sidebar -->
            </div>
            <!-- END Options -->
        </div>
    </div>
    <!-- END Side Header -->

    <!-- Sidebar Scrolling -->
    <div class="js-sidebar-scroll">
        <!-- Side Actions -->
        <!-- END Side Actions -->

        <!-- Side Navigation -->
        <div class="content-side">
            <ul class="nav-main">
                <li class="nav-main-item">
                    <a class="nav-main-link active" href="{{ route('admin.home') }}">
                        <i class="nav-main-link-icon fa fa-rocket"></i>
                        <span class="nav-main-link-name">{{ __('dashboard.home') }}</span>
                    </a>
                </li>

                @can('drivers')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.drivers.index') }}">
                            <i class="nav-main-link-icon fa fa-users"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.drivers') }}</span>
                        </a>
                    </li>
                @endcan

                @can('clients')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.clients.index') }}">
                            <i class="nav-main-link-icon fa fa-users"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.clients') }}</span>
                        </a>
                    </li>
                @endcan

                @can('rates')
                    <li class="nav-main-item">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                           aria-expanded="false" href="#">
                            <i class="nav-main-link-icon fa fa-star"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.rates') }}</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link" href="{{ route('admin.rates.index') }}">
                                    <i class="nav-main-link-icon fa fa-star"></i>
                                    <span class="nav-main-link-name">{{ __('dashboard.driver_rates') }}</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link" href="{{ route('admin.client_rate') }}">
                                    <i class="nav-main-link-icon fa fa-star"></i>
                                    <span class="nav-main-link-name">{{ __('dashboard.client_rates') }}</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan
                @can('invoices')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.invoices.index') }}">
                            <i class="nav-main-link-icon fa fa-file-invoice"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.invoices') }}</span>
                        </a>
                    </li>
                @endcan

                @can('type_trips')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.type_trips.index') }}">
                            <i class="nav-main-link-icon fa fa-car"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.type_trips') }}</span>
                        </a>
                    </li>
                @endcan
                @can('trips')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.trips.index') }}">
                            <i class="nav-main-link-icon fa fa-car"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.trips') }}</span>
                        </a>
                    </li>
                @endcan

                <!-- coupons -->
                @can('coupons')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.coupons.index') }}">
                            <i class="nav-main-link-icon fa fa-percent"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.coupons') }}</span>
                        </a>
                    </li>
                @endcan

                <!--Notifications -->
                @can('notifications')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.notifications.index') }}">
                            <i class="nav-main-link-icon fa fa-bell"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.notifications') }}</span>
                        </a>
                    </li>
                @endcan

                <!--Reports -->
                @can('reports')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.reports.index') }}">
                            <i class="nav-main-link-icon fa fa-chart-line"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.reports') }}</span>
                        </a>
                    </li>
                @endcan


                {{--                @can('countries')--}}
                {{--                    <li class="nav-main-item">--}}
                {{--                        <a class="nav-main-link" href="{{ route('admin.countries.index') }}">--}}
                {{--                            <i class="nav-main-link-icon fa fa-map-marker-alt"></i>--}}
                {{--                            <span class="nav-main-link-name">{{ __('dashboard.countries') }}</span>--}}
                {{--                        </a>--}}
                {{--                    </li>--}}
                {{--                @endcan--}}

                {{--                @can('states')--}}
                {{--                    <li class="nav-main-item">--}}
                {{--                        <a class="nav-main-link" href="{{ route('admin.states.index') }}">--}}
                {{--                            <i class="nav-main-link-icon fa fa-map-marker-alt"></i>--}}
                {{--                            <span class="nav-main-link-name">{{ __('dashboard.states') }}</span>--}}
                {{--                        </a>--}}
                {{--                    </li>--}}
                {{--                @endcan--}}


                {{--                @can('services')--}}
                {{--                    <li class="nav-main-item">--}}
                {{--                        <a class="nav-main-link" href="{{ route('admin.services.index') }}">--}}
                {{--                            <i class="nav-main-link-icon fa fa-companies"></i>--}}
                {{--                            <span class="nav-main-link-name">{{ __('dashboard.services') }}</span>--}}
                {{--                        </a>--}}
                {{--                    </li>--}}
                {{--                @endcan--}}

                @can('settings')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.settings.edit') }}">
                            <i class="nav-main-link-icon fa fa-cog"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.settings') }}</span>
                        </a>
                    </li>
                @endcan

                @can('users')
                    <li class="nav-main-item">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                           aria-expanded="false" href="#">
                            <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                            <i class="nav-main-link-icon fa fa-users"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.managament_users') }}</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link" href="{{ route('admin.users.index') }}">
                                    <span class="nav-main-link-name">{{ __('dashboard.list_of_users') }}</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link" href="{{ route('admin.users.create') }}">
                                    <span class="nav-main-link-name">{{ __('dashboard.add_user') }}</span>
                                </a>
                            </li>
                        </ul>
                        @can('roles')
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link" href="{{ route('admin.roles.index') }}">
                                        <span class="nav-main-link-name">{{ __('dashboard.managament_roles') }}</span>
                                    </a>
                                </li>
                            </ul>
                        @endcan
                    </li>
                @endcan

                @can('contacts')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.contacts.index') }}">
                            <i class="nav-main-link-icon fa fa-circle-info"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.contacts') }}</span>
                        </a>
                    </li>
                @endcan

                @can('sliders')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.sliders.index') }}">
                            <i class="nav-main-link-icon fa fa-sliders"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.sliders') }}</span>
                        </a>
                    </li>
                @endcan

                @can('abouts')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.abouts.edit') }}">
                            <i class="nav-main-link-icon fa fa-cog"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.abouts') }}</span>
                        </a>
                    </li>
                @endcan
                @can('privacy_polices')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.privacy_polices.edit') }}">
                            <i class="nav-main-link-icon fa fa-cog"></i>
                            <span class="nav-main-link-name">{{ __('dashboard.privacy_polices') }}</span>
                        </a>
                    </li>
                @endcan
                @can('terms_conditions')
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="{{ route('admin.terms_conditions.edit') }}">
                            <i class="nav-main-link-icon fa fa-file-contract
                            "></i>
                            <span class="nav-main-link-name">{{ __('dashboard.terms_conditions') }}</span>
                        </a>
                    </li>
                @endcan
                <li class="nav-main-heading">{{ __('dashboard.dashboards') }}</li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{ route('admin.home') }}">
                        <i class="nav-main-link-icon fa fa-arrow-left"></i>
                        <span class="nav-main-link-name">{{ __('dashboard.go_back') }}</span>
                    </a>
                </li>
                <!-- logout-->
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{ route('admin.logout') }}">
                        <i class="nav-main-link-icon fa fa-sign-out-alt"></i>
                        <span class="nav-main-link-name">{{ __('dashboard.logout') }}</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- END Side Navigation -->
    </div>
    <!-- END Sidebar Scrolling -->
</nav>
