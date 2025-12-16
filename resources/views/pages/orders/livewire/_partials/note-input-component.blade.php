<div>
    <input type="text"
           wire:model.live="noteValue"
           wire:input="searchNotes"
           wire:focus="searchNotes"
           wire:blur="clearSuggestions"
           autocomplete="off"
           id="note-input"
           name="note"
           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
           placeholder="{{ __('Order note') }}"/>

    <div wire:loading class="position-absolute top-50 end-0 translate-middle-y pe-3">
        <span class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
    </div>

    @if(!empty($suggestions))
        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-100 py-4 show"
             data-kt-menu="true"
             id="suggestions-menu"
             style="position: absolute; z-index: 105; left: 0px; top: 100%;">
            <!--begin::Menu item-->
            <div class="menu-item px-3">
                <div wire:loading wire:target="searchNotes" class="menu-link px-3 text-center">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="ms-2">{{ __('Loading...') }}</span>
                </div>

                <div wire:loading.remove wire:target="searchNotes">
                    @foreach($suggestions as $suggestion)
                        <a href="#"
                           class="menu-link px-3 suggestion-link"
                           data-suggestion="{{ $suggestion }}">
                            {{ $suggestion }}
                        </a>
                    @endforeach
                </div>
            </div>
            <!--end::Menu item-->
        </div>
    @endif
</div>

@push('scripts')
    <script>
        $(document).on('click', '.suggestion-link', function(e) {
            e.preventDefault();
            var suggestion = $(this).data('suggestion');
            $('#note-input').val(suggestion);
            Livewire.dispatch('note-selected', { noteValue: suggestion });
        });
    </script>
@endpush