@if(!empty($suggestions))
    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-100 py-4 show"
         data-kt-menu="true"
         id="suggestions-menu"
         style="position: absolute; z-index: 105; left: 0px; top: 100%;">
        <!--begin::Menu item-->
        <div class="menu-item px-3">
            @foreach($suggestions as $suggestion)
                <a href="#"
                   class="menu-link px-3"
                   wire:click="acceptSuggestion('{{ $suggestion }}')">
                    {{ $suggestion }}
                </a>
            @endforeach
        </div>
        <!--end::Menu item-->
    </div>
@endif