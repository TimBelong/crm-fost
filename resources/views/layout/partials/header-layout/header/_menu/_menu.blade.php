<!--begin::Menu wrapper-->
<div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="{default: 'append', lg: 'prepend'}" data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
	<!--begin::Menu-->
	<div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0" id="kt_app_header_menu" data-kt-menu="true">
		<!-- Dashboard -->
		@if(Auth::user()?->hasAnyRole(['client', 'administrator', 'superadmin']))
		<div class="menu-item">
			<a class="menu-link" href="{{ route('dashboard') }}">
				<span class="menu-title">{{ __('Dashboard') }}</span>
			</a>
		</div>
		@endif

		<!-- Administration -->
		@if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
		<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">{{ __('Administration') }}</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
			<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
				<!-- Employees dropdown -->
				<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start" class="menu-item menu-lg-down-accordion">
					<span class="menu-link">
						<span class="menu-title">{{ __('Employees') }}</span>
						<span class="menu-arrow"></span>
					</span>
					<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
						<a class="menu-link" href="{{ route('employees.index') }}">
							<span class="menu-title">{{ __('Employees') }}</span>
						</a>
						<a class="menu-link" href="{{ route('employees.subsupplier') }}">
							<span class="menu-title">{{ __('Subsupplier') }}</span>
						</a>
					</div>
				</div>
				<!-- Orders dropdown -->
				<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start" class="menu-item menu-lg-down-accordion">
					<span class="menu-link">
						<span class="menu-title">{{ __('Orders') }}</span>
						<span class="menu-arrow"></span>
					</span>
					<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
						<a class="menu-link" href="{{ route('orders.index') }}">
							<span class="menu-title">{{ __('All') }}</span>
						</a>
						<a class="menu-link" href="{{ route('orders.regular') }}">
							<span class="menu-title">{{ __('Regular') }}</span>
						</a>
						<a class="menu-link" href="{{ route('orders.cumulative') }}">
							<span class="menu-title">{{ __('Cumulative') }}</span>
						</a>
						<a class="menu-link" href="{{ route('orders.accident') }}">
							<span class="menu-title">{{ __('Accident') }}</span>
						</a>
					</div>
				</div>
				<!-- Остальные пункты меню -->
				<a class="menu-link" href="{{ route('clients.index') }}">
					<span class="menu-title">{{ __('Clients') }}</span>
				</a>
				<a class="menu-link" href="{{ route('cars.index') }}">
					<span class="menu-title">{{ __('Cars') }}</span>
				</a>
				<a class="menu-link" href="{{ route('suppliers.index') }}">
					<span class="menu-title">{{ __('Suppliers') }}</span>
				</a>
				<a class="menu-link" href="{{ route('visits-schedule.calendar') }}">
					<span class="menu-title">{{ __('Visits') }}</span>
				</a>
				<a class="menu-link" href="{{ route('invoices.index') }}">
					<span class="menu-title">{{ __('Invoices') }}</span>
				</a>
				<!-- Invoice System submenu -->
				<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start" class="menu-item menu-lg-down-accordion">
					<span class="menu-link">
						<span class="menu-title">{{ __('Attendance System') }}</span>
						<span class="menu-arrow"></span>
					</span>
					<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
						<a class="menu-link" href="{{ route('attendance-wage-rates.default-wage-rates') }}">
							<span class="menu-title">{{ __('Default wage rate settings') }}</span>
						</a>
						<a class="menu-link" href="{{ route('attendance-wage-rates.employee-rates') }}">
							<span class="menu-title">{{ __('Employee rates') }}</span>
						</a>
					</div>
				</div>
				<a class="menu-link" href="{{ route('planning-system.index') }}">
					<span class="menu-title">{{ __('Planning System') }}</span>
				</a>
				<!-- Settings submenu -->
				<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start" class="menu-item menu-lg-down-accordion">
					<span class="menu-link">
						<span class="menu-title">{{ __('Settings') }}</span>
						<span class="menu-arrow"></span>
					</span>
					<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
						<a class="menu-link" href="{{ route('services.index') }}">
							<span class="menu-title">{{ __('Services') }}</span>
						</a>
						<a class="menu-link" href="{{ route('departments.index') }}">
							<span class="menu-title">{{ __('Departments') }}</span>
						</a>
						<a class="menu-link" href="{{ route('materials.index') }}">
							<span class="menu-title">{{ __('Materials') }}</span>
						</a>
						<a class="menu-link" href="{{ route('transportation.index') }}">
							<span class="menu-title">{{ __('Transportation') }}</span>
						</a>
						<a class="menu-link" href="{{ route('wage-rates.index') }}">
							<span class="menu-title">{{ __('Wage rates') }}</span>
						</a>
					</div>
				</div>
				<!-- User Management submenu -->
				<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start" class="menu-item menu-lg-down-accordion">
					<span class="menu-link">
						<span class="menu-title">{{ __('User Management') }}</span>
						<span class="menu-arrow"></span>
					</span>
					<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
						<a class="menu-link" href="{{ route('user-management.users.index') }}">
							<span class="menu-title">{{ __('Users') }}</span>
						</a>
						<a class="menu-link" href="{{ route('user-management.roles.index') }}">
							<span class="menu-title">{{ __('Roles') }}</span>
						</a>
						<a class="menu-link" href="{{ route('user-management.permissions.index') }}">
							<span class="menu-title">{{ __('Permissions') }}</span>
						</a>
					</div>
				</div>
			</div>
		</div>
		@endif

		<!-- System -->
		@if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
		<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">{{ __('System') }}</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
			<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
				<a class="menu-link" href="{{ route('disk-details.list') }}">
					<span class="menu-title">{{ __('Disk Details') }}</span>
				</a>
			</div>
		</div>
		@endif

		<!-- Tickets -->
		@if(Auth::user()?->hasAnyRole(['tickets', 'administrator', 'superadmin']))
		<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-lg-down-accordion me-0 me-lg-2">
			<span class="menu-link">
				<span class="menu-title">{{ __('Ticket system') }}</span>
				<span class="menu-arrow d-lg-none"></span>
			</span>
			<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px">
				<a class="menu-link" href="{{ route('tickets.index') }}">
					<span class="menu-title">{{ __('Single Tickets') }}</span>
				</a>
				<a class="menu-link" href="{{ route('tickets.recurring.index') }}">
					<span class="menu-title">{{ __('Recurring tickets') }}</span>
				</a>
				<a class="menu-link" href="{{ route('tickets.closed') }}">
					<span class="menu-title">{{ __('Closed Tickets') }}</span>
				</a>
				<a class="menu-link" href="{{ route('tickets.calendar') }}">
					<span class="menu-title">{{ __('Tickets calendar') }}</span>
				</a>
			</div>
		</div>
		@endif
	</div>
	<!--end::Menu-->
</div>
<!--end::Menu wrapper-->
