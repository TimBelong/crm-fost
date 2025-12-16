@php
    use App\Actions\GetThemeType;use App\Models\User;

 /**
  * @var User $user
  */
@endphp
<x-default-layout>

    @section('title')
        {{ __('User') }} {{ $user->getName() }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('user-management.users.show', $user) }}
    @endsection

    <!--begin::Layout-->
    <div class="d-flex flex-column flex-lg-row">
        <!--begin::Sidebar-->
        <div class="flex-column flex-lg-row-auto w-lg-250px w-xl-350px mb-10">
            <!--begin::Card-->
            <div class="card mb-5 mb-xl-8">
                <!--begin::Card body-->
                <div class="card-body">
                    <!--begin::Summary-->
                    <!--begin::User Info-->
                    <div class="d-flex flex-center flex-column py-5">
                        <!--begin::Avatar-->
                        <div class="symbol symbol-100px symbol-circle mb-7">
                            @if($user->profile_photo_url)
                                <img src="{{ $user->profile_photo_url }}" alt="image"/>
                            @else
                                <div class="symbol-label fs-3 {{ app(GetThemeType::class)->handle('bg-light-? text-?', $user->getName()) }}">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <!--end::Avatar-->
                        <!--begin::Name-->
                        <a href="#"
                           class="fs-3 text-gray-800 text-hover-primary fw-bold mb-3">{{ $user->getName() }}</a>
                        <!--end::Name-->
                        <!--begin::Position-->
                        <div class="mb-9">
                            @foreach($user->roles as $role)
                                <!--begin::Badge-->
                                <div class="badge badge-lg badge-light-primary d-inline me-2">
                                    {{ ucwords($role->name) }}
                                </div>
                                <!--begin::Badge-->
                            @endforeach
                        </div>
                        <!--end::Position-->
                    </div>
                    <!--end::User Info-->
                    <!--end::Summary-->
                    <!--begin::Details toggle-->
                    <div class="d-flex flex-stack fs-4 py-3">
                        <div class="fw-bold rotate collapsible" data-bs-toggle="collapse" href="#kt_user_view_details"
                             role="button" aria-expanded="false" aria-controls="kt_user_view_details">
                            {{ __('Details') }}
                            <span class="ms-2 rotate-180">
                                <i class="ki-duotone ki-down fs-3"></i>
                            </span>
                        </div>
                    </div>
                    <!--end::Details toggle-->
                    <div class="separator"></div>
                    <!--begin::Details content-->
                    <div id="kt_user_view_details" class="collapse show">
                        <div class="pb-5 fs-6">
                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Account ID</div>
                            <div class="text-gray-600">ID-{{$user->getId()}}</div>
                            <!--end::Details item-->
                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Email</div>
                            <div class="text-gray-600">
                                <a href="#" class="text-gray-600 text-hover-primary">
                                    {{ $user->getEmail() }}
                                </a>
                            </div>
                            <!--end::Details item-->
                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">
                                {{ __('Last Login') }}
                            </div>
                            <div class="text-gray-600">
                                {{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : 'Never' }}
                            </div>
                            <!--end::Details item-->
                        </div>
                    </div>
                    <!--end::Details content-->
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Sidebar-->
        <!--begin::Content-->
        <div class="flex-lg-row-fluid ms-lg-15">
            <!--begin:::Tab content-->
            <div class="tab-content" id="myTabContent">
                <!--begin:::Tab pane-->
                <div class="tab-pane fade show active" id="kt_user_view_overview_security" role="tabpanel">
                    <!--begin::Card-->
                    <div class="card pt-4 mb-6 mb-xl-9">
                        <!--begin::Card header-->
                        <div class="card-header border-0">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <h2>
                                    {{ __('Profile') }}
                                </h2>
                            </div>
                            <!--end::Card title-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-0 pb-5">
                            <!--begin::Table wrapper-->
                            <div class="table-responsive">
                                <!--begin::Table-->
                                <table class="table align-middle table-row-dashed gy-5"
                                       id="kt_table_users_login_session">
                                    <tbody class="fs-6 fw-semibold text-gray-600">
                                    <tr>
                                        <td>
                                            {{ __('Email') }}
                                        </td>
                                        <td>
                                            {{ $user->getEmail() }}
                                        </td>
                                        <td class="text-end"></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            {{ __('Full Name') }}
                                        </td>
                                        <td>
                                            {{ $user->getName() }}
                                        </td>
                                        <td class="text-end">
                                            <button type="button"
                                                    class="btn btn-icon btn-active-light-primary w-30px h-30px ms-auto"
                                                    data-bs-toggle="modal" data-bs-target="#kt_modal_edit_user">
                                                <i class="ki-duotone ki-pencil fs-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </button>
                                        </td>
                                    </tr>
                                    @if(loggedUser($user->getId()))
                                        <tr>
                                            <td>
                                                {{ __('Password') }}
                                            </td>
                                            <td>******</td>
                                            <td class="text-end">
                                                <button type="button"
                                                        class="btn btn-icon btn-active-light-primary w-30px h-30px ms-auto"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#kt_modal_update_password">
                                                    <i class="ki-duotone ki-pencil fs-3">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td>
                                            {{ __('Roles') }}
                                        </td>
                                        <td>
                                            <div>
                                                @foreach($user->roles as $role)
                                                    <!--begin::Badge-->
                                                    <div class="badge badge-lg badge-light-primary d-inline me-2">
                                                        {{ ucwords($role->name) }}
                                                    </div>
                                                    <!--begin::Badge-->
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button type="button"
                                                    class="btn btn-icon btn-active-light-primary w-30px h-30px ms-auto"
                                                    data-bs-toggle="modal" data-bs-target="#kt_modal_edit_user_role">
                                                <i class="ki-duotone ki-pencil fs-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <!--end::Table-->
                            </div>
                            <!--end::Table wrapper-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end:::Tab pane-->
            </div>
            <!--end:::Tab content-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Layout-->
    <!--begin::Modals-->
    <!--begin::Modal - Update name-->
    <livewire:user.edit-user-modal :user="$user"></livewire:user.edit-user-modal>
    <!--end::Modal - Update name-->
    <!--begin::Modal - Update roles-->
    <livewire:user.update-user-role-modal :user="$user"></livewire:user.update-user-role-modal>
    <!--end::Modal - Update roles-->
    <!--begin::Modal - Update roles-->
    <livewire:user.update-password-modal :user="$user"></livewire:user.update-password-modal>
    <!--end::Modal - Update roles-->
    <script>

        function hideModal(modalSelector) {
            if (modalSelector.is(':visible')) {
                let modal = bootstrap.Modal.getInstance(modalSelector);
                modal.hide();
            }
        }

        document.addEventListener('livewire:init', function () {
            Livewire.on('success', function () {
                let modals = document.querySelectorAll('.modal');


                $('.modal').each(function () {
                    hideModal($(this));
                });
            });
        });
    </script>
    <!--end::Modals-->
</x-default-layout>
