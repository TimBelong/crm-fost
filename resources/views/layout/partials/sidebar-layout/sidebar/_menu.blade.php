@php
    use Illuminate\Support\Facades\Auth;
    use App\Helpers\Html\BranchesWithoutCoordinatesBadge;
    use App\Helpers\Html\EmployeesWithoutResidencePermitBadge;
@endphp
        <!--begin::sidebar menu-->
<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
    <!--begin::Menu wrapper-->
    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true"
         data-kt-scroll-activate="true" data-kt-scroll-height="auto"
         data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
         data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
        <!--begin::Menu-->
        <div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu"
             data-kt-menu="true" data-kt-menu-expand="false">
            @if(Auth::user()?->hasAnyRole(['client', 'administrator', 'superadmin']))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">
                        {{ __('Dashboard') }}
                    </span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->
            @endif

            <!--begin:Menu item-->
            <div class="menu-item pt-5">
                <!--begin:Menu content-->
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7">
                        {{ __('Administration') }}
                    </span>
                </div>
                <!--end:Menu content-->
            </div>
            <!--end:Menu item-->

            @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                <div data-kt-menu-trigger="click"
                     class="menu-item menu-accordion {{ request()->routeIs('employees.*') ? 'show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                    <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                    <span class="menu-title">
                        {{ __('Stuff') }}
                    </span>
                    <span class="menu-arrow"></span>
                </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <a class="menu-link {{ request()->routeIs('employees.index') ? 'active' : '' }}"
                           href="{{ route('employees.index') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">
                                {{ __('Employees') }}
                                {!! EmployeesWithoutResidencePermitBadge::render('company') !!}
                            </span>
                        </a>
                        <!--begin:Menu link-->
                        <a class="menu-link {{ request()->routeIs('employees.subsupplier') ? 'active' : '' }}"
                           href="{{ route('employees.subsupplier') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">
                                {{ __('Subsupplier') }}
                                {!! EmployeesWithoutResidencePermitBadge::render('supplier') !!}
                            </span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                </div>
                <!--end:Menu item-->
            @endif

            @if(Auth::user()->hasAnyRole(['administrator', 'superadmin', 'client']))
                <div data-kt-menu-trigger="click"
                     class="menu-item menu-accordion {{ request()->routeIs('orders.*') ? 'show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">
                            {{ __('Orders') }}
                        </span>
                        <span class="menu-arrow"></span>
                    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">

                        <a class="menu-link {{ request()->routeIs('orders.index') ? 'active' : '' }}"
                           href="{{ route('orders.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                            <span class="menu-title">
                                {{ __('All') }}
                                            </span>
                        </a>
                        <!--begin:Menu link-->
                        <a class="menu-link {{ request()->routeIs('orders.regular') ? 'active' : '' }}"
                           href="{{ route('orders.regular') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                            <span class="menu-title">
                                {{ __('Regular') }}
                                            </span>
                        </a>
                        <!--end:Menu link-->
                        <!--begin:Menu link-->
                        <a class="menu-link {{ request()->routeIs('orders.cumulative') ? 'active' : '' }}"
                           href="{{ route('orders.cumulative') }}">
                           <span class="menu-bullet">
                               <span class="bullet bullet-dot"></span>
                           </span>
                            <span class="menu-title">
                               {{ __('Cumulative') }}
                           </span>
                        </a>
                        <!--end:Menu link-->
                        <!--begin:Menu link-->
                        <a class="menu-link {{ request()->routeIs('orders.accident') ? 'active' : '' }}"
                           href="{{ route('orders.accident') }}">
                           <span class="menu-bullet">
                               <span class="bullet bullet-dot"></span>
                           </span>
                            <span class="menu-title">
                               {{ __('Accident') }}
                           </span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                </div>
                <!--end:Menu sub-->
                <!--end:Menu item-->
            @endif
            {{--            @if(auth()->user()->hasAnyRole(['administrator', 'superadmin']) || auth()->user()->hasAnyPermission(['employees.manage']))--}}
            {{--                <!--begin:Menu item-->--}}
            {{--                <div class="menu-item">--}}
            {{--                    <!--begin:Menu link-->--}}
            {{--                    <a class="menu-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"--}}
            {{--                       href="{{ route('employees.index') }}">--}}
            {{--                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>--}}
            {{--                        <span class="menu-title">--}}
            {{--                        {{ __('Employees') }}--}}
            {{--                    </span>--}}
            {{--                    </a>--}}
            {{--                    <!--end:Menu link-->--}}
            {{--                </div>--}}
            {{--                <!--end:Menu item-->--}}
            {{--            @endif--}}

            @if(auth()->user()->hasAnyRole(['administrator', 'superadmin']))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('clients.*') ? 'active' : '' }}"
                       href="{{ route('clients.index') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title custom_title">
                            {{ __('Clients') }}
                            {!! BranchesWithoutCoordinatesBadge::render() !!}
                        </span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->
            @endif
            @if(auth()->user()->hasAnyRole(['cars.control']))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('cars.index') ? 'active' : '' }}"
                       href="{{ route('cars.index') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">
                                    {{ __('Cars') }}
                        </span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->
            @endif
            @if(auth()->user()->hasAnyRole(['administrator', 'superadmin']))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('suppliers.index') ? 'active' : '' }}"
                       href="{{ route('suppliers.index') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">
                                    {{ __('Suppliers') }}
                                </span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->
            @endif
            @if(Auth::user()?->hasAnyRole(['client', 'administrator', 'superadmin']))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('visits-schedule.calendar') ? 'active' : '' }}"
                       href="{{ route('visits-schedule.calendar') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">
                        {{ __('Visits') }}
                    </span>
                    </a>
                    <!--end:Menu link-->
                </div>
            @endif
            @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('invoices.index') ? 'active' : '' }}"
                       href="{{ route('invoices.index') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">{{ __('Invoices') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->
                <!--begin:Menu item-->
                <div data-kt-menu-trigger="click"
                     class="menu-item menu-accordion {{ request()->routeIs('attendance-wage-rates.*') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
                        <span class="menu-icon">{!! getIcon('abstract-28', 'fs-2') !!}</span>
                        <span class="menu-title">
                            {{ __('Attendance System') }}
                        </span>
                        <span class="menu-arrow"></span>
                    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('attendance-wage-rates.default-wage-rates') ? 'active' : '' }}"
                               href="{{ route('attendance-wage-rates.default-wage-rates') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">
                                    {{ __('Default wage rate settings') }}
                                </span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('attendance-wage-rates.employee-rates') ? 'active' : '' }}"
                               href="{{ route('attendance-wage-rates.employee-rates') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">{{ __('Employee rates') }}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('planning-system.*') ? 'active' : '' }}"
                       href="{{ route('planning-system.index') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">{{ __('Planning System') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->
                <!--begin:Menu item-->
                <div data-kt-menu-trigger="click"
                     class="menu-item menu-accordion {{ request()->routeIs(['services.*', 'departments.*', 'materials.*', 'transportation.*', 'wage-rates.*']) ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
					    <span class="menu-icon">{!! getIcon('abstract-28', 'fs-2') !!}</span>
					    <span class="menu-title">
                            {{ __('Settings') }}
                        </span>
					    <span class="menu-arrow"></span>
				    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('services.*') ? 'active' : '' }}"
                               href="{{ route('services.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">
                                    {{ __('Services') }}
                                </span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('departments.index') ? 'active' : '' }}"
                               href="{{ route('departments.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">{{ __('Departments') }}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('materials.index') ? 'active' : '' }}"
                               href="{{ route('materials.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">{{ __('Materials') }}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('transportation.index') ? 'active' : '' }}"
                               href="{{ route('transportation.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">{{ __('Transportation') }}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('wage-rates.index') ? 'active' : '' }}"
                               href="{{ route('wage-rates.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">{{ __('Wage rates') }}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('visit-types.index') ? 'active' : '' }}"
                               href="{{ route('visit-types.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">{{ __('Visit Types') }}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->
                <!--begin:Menu item-->
                <div data-kt-menu-trigger="click"
                     class="menu-item menu-accordion {{ request()->routeIs('user-management.*') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
					    <span class="menu-icon">{!! getIcon('abstract-28', 'fs-2') !!}</span>
					    <span class="menu-title">
                            {{ __('User Management') }}
                        </span>
					    <span class="menu-arrow"></span>
				    </span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}"
                               href="{{ route('user-management.users.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">
                                    {{ __('Users') }}
                                </span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}"
                               href="{{ route('user-management.roles.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                                <span class="menu-title">
                                {{ __('Roles') }}
                            </span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}"
                               href="{{ route('user-management.permissions.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
                                <span class="menu-title">
                                {{ __('Permissions') }}
                            </span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->
                <div class="menu-item pt-5">
                    <!--begin:Menu content-->
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7">
                            {{ __('System') }}
                        </span>
                    </div>
                    <!--end:Menu content-->
                </div>
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('disk_details.list') ? 'active' : '' }}"
                       href="{{ route('disk-details.list') }}">
                        <span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
                        <span class="menu-title">
                            {{ __('Disk Details') }}
                        </span>
                    </a>
                    <!--end:Menu link-->
                </div>
            @endif
            @if(Auth::user()?->hasAnyRole(['tickets', 'administrator', 'superadmin']))
                <div class="menu-item pt-5">
                    <!--begin:Menu content-->
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7">
                            {{ __('Ticket system') }}
                        </span>
                    </div>
                    <!--end:Menu content-->
                </div>
                <!--begin:Menu item-->
                <div data-kt-menu-trigger="click"
                     class="menu-item menu-accordion {{ request()->routeIs('tickets.*') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <span class="menu-link">
					<span class="menu-icon">{!! getIcon('abstract-28', 'fs-2') !!}</span>
					<span class="menu-title">
                        {{ __('Ticket management') }}
                    </span>
					<span class="menu-arrow"></span>
				</span>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('tickets.index') ? 'active' : '' }}"
                               href="{{ route('tickets.index') }}">
							    <span class="menu-bullet">
							    	<span class="bullet bullet-dot"></span>
							    </span>
                                <span class="menu-title">
                                    {{ __('Single Tickets') }}
                                </span>
                            </a>
                            <!--end:Menu link-->
                        </div>

                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('tickets.recurring.index') ? 'active' : '' }}"
                               href="{{ route('tickets.recurring.index') }}">
							    <span class="menu-bullet">
							    	<span class="bullet bullet-dot"></span>
							    </span>
                                <span class="menu-title">
                                    {{ __('Recurring tickets') }}
                                </span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('tickets.closed') ? 'active' : '' }}"
                               href="{{ route('tickets.closed') }}">
							    <span class="menu-bullet">
							    	<span class="bullet bullet-dot"></span>
							    </span>
                                <span class="menu-title">
                                    {{ __('Closed Tickets') }}
                                </span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ request()->routeIs('tickets.calendar') ? 'active' : '' }}"
                               href="{{ route('tickets.calendar') }}">
                               <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                               </span>
                                <span class="menu-title">{{ __('Tickets calendar') }}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->
            @endif
        </div>
        <!--end::Menu-->
    </div>
    <!--end::Menu wrapper-->
</div>
<!--end::sidebar menu-->
