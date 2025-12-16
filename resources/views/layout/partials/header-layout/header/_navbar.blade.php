@php use App\Actions\GetThemeType;use App\Models\Companies; use Illuminate\Support\Facades\Auth; @endphp
@php
    /**
     * @var Companies[] $companies
     */
@endphp

        <!--begin::Navbar-->
<div class="app-navbar flex-shrink-0">

    @if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
        <!--begin::My apps links-->
        <div class="app-navbar-item ms-1 ms-md-4">
            <!--begin::Menu wrapper-->
            <div class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px"
                 data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
                 data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-element-11 fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                </i>
            </div>
            <!--begin::My apps-->
            <div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-350px" data-kt-menu="true">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <!--begin::Card title-->
                        <div class="card-title">
                            {{ __('Companies') }}
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body py-5">
                        <!--begin::Scroll-->
                        <div class="mh-450px scroll-y me-n5 pe-5">
                            <!--begin::Row-->
                            <div class="row g-2">
                                @foreach($companies as $company)
                                    <!--begin::Col-->
                                    <div class="col-4">
                                        <a href="{{ route('company.switch', ['companyId' => $company->getId()]) }}"
                                           class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3">
                                            <img src="{{ image('logos/'.$company->getCode()).'/small-logo.png' }}"
                                                 class="w-25px h-25px mb-2" alt=""/>
                                            <span class="fw-semibold">{{ $company->getName() }}</span>
                                        </a>
                                    </div>
                                    <!--end::Col-->
                                @endforeach
                            </div>
                            <!--end::Row-->
                        </div>
                        <!--end::Scroll-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::My apps-->
            <!--end::Menu wrapper-->
        </div>
        <!--end::My apps links-->
    @endif
    <!--begin::User menu-->
    <div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
        <!--begin::Menu wrapper-->
        <div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
             data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
            @if(Auth::user()->profile_photo_url)
                <img src="{{ Auth::user()->profile_photo_url }}" class="rounded-3" alt="user"/>
            @else
                <div class="symbol-label fs-3 {{ app(GetThemeType::class)->handle('bg-light-? text-?', Auth::user()->name) }}">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            @endif
        </div>
        @include('partials/menus/_user-account-menu')
        <!--end::Menu wrapper-->
    </div>
    <!--end::User menu-->
    <!--begin::Header menu toggle-->
    <div class="app-navbar-item d-lg-none ms-2 me-n2" title="Show header menu">
        <div class="btn btn-flex btn-icon btn-active-color-primary w-30px h-30px"
             id="kt_app_header_menu_toggle">
            {!! getIcon('element-4', 'fs-1') !!}
        </div>
    </div>
    <!--end::Header menu toggle-->
    <!--begin::Aside toggle-->
    <!--end::Header menu toggle-->
</div>
<!--end::Navbar-->
