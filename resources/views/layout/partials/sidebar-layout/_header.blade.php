<!--begin::Header-->
<div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize" data-kt-sticky-offset="{default: '200px', lg: '0'}" data-kt-sticky-animation="false">
	<!--begin::Header container-->
	<div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
		<!--begin::Sidebar mobile toggle-->
		<div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2" title="Show sidebar menu">
			<div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">{!! getIcon('abstract-14', 'fs-2 fs-md-1') !!}</div>
		</div>
		<!--end::Sidebar mobile toggle-->
		<!--begin::Mobile logo and navigation-->
		<div class="mobile-header-wrapper d-flex align-items-center flex-grow-1 flex-lg-grow-0">
			<a href="{{ route('dashboard') }}" class="d-lg-none mobile-logo">
				<img alt="Logo" src="{{ image('logos/'.Auth::user()->activeCompany->getCode(). '/logo.png') }}" class="h-30px" />
			</a>
			<div class="mobile-nav-buttons d-flex d-lg-none align-items-center ms-2 ms-sm-10">
				<button id="browser_back_button" class="btn btn-sm ripple-button me-2 me-sm-5 rounded-3 shadow-sm">
					{!! getIcon('arrow-left', 'fs-1 text-bold') !!}
				</button>
				<button id="browser_forward_button" class="btn btn-sm ripple-button rounded-3 shadow-sm">
					{!! getIcon('arrow-right', 'fs-1 text-bold') !!}
				</button>
			</div>
		</div>
		<!--end::Mobile logo and navigation-->
		<!--begin::Header wrapper-->
		<div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
			@include(config('settings.KT_THEME_LAYOUT_DIR').'/partials/sidebar-layout/header/_menu/_menu')
			@include(config('settings.KT_THEME_LAYOUT_DIR').'/partials/sidebar-layout/header/_navbar')
		</div>
		<!--end::Header wrapper-->
	</div>
	<!--end::Header container-->
</div>
<!--end::Header-->