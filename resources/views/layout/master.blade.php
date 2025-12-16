<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! printHtmlAttributes('html') !!}>
<!--begin::Head-->
<head>
    <base href=""/>
    <title>
        {{ config('app.name') }} - @yield('title')
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8"/>
    <meta name="description" content=""/>
    <meta name="keywords" content=""/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta property="og:locale" content="en_US"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content=""/>
    <link rel="canonical" href=""/>

    {!! includeFavicon() !!}

    <!--begin::Fonts-->
    {!! includeFonts() !!}
    <!--end::Fonts-->

    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    @foreach(getGlobalAssets('css') as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    <!--end::Global Stylesheets Bundle-->

    <!--begin::Vendor Stylesheets(used by this page)-->
    @foreach(getVendors('css') as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    <!--end::Vendor Stylesheets-->

    <!--begin::Custom Stylesheets(optional)-->
    @foreach(getCustomCss() as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    <!--end::Custom Stylesheets-->

    @livewireStyles
</head>
<!--end::Head-->

<!--begin::Body-->
<body {!! printHtmlClasses('body') !!} {!! printHtmlAttributes('body') !!}>

@include('partials/theme-mode/_init')

@yield('content')
@if (Auth::check())
    <livewire:notifications></livewire:notifications>
@endif

<!--begin::Javascript-->
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
@foreach(getGlobalAssets() as $path)
    {!! sprintf('<script src="%s"></script>', asset($path)) !!}
@endforeach
<!--end::Global Javascript Bundle-->

<!--begin::Vendors Javascript(used by this page)-->
@foreach(getVendors('js') as $path)
    {!! sprintf('<script src="%s"></script>', asset($path)) !!}
@endforeach
<!--end::Vendors Javascript-->

<!--begin::Custom Javascript(optional)-->
@foreach(getCustomJs() as $path)
    {!! sprintf('<script src="%s"></script>', asset($path)) !!}
@endforeach

<script>
    (g => {
        var h, a, k, p = "The Google Maps JavaScript API", c = "google", l = "importLibrary", q = "__ib__",
            m = document, b = window;
        b = b[c] || (b[c] = {});
        var d = b.maps || (b.maps = {}), r = new Set, e = new URLSearchParams,
            u = () => h || (h = new Promise(async (f, n) => {
                await (a = m.createElement("script"));
                e.set("libraries", [...r] + "");
                for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                e.set("callback", c + ".maps." + q);
                a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                d[q] = f;
                a.onerror = () => h = n(Error(p + " could not load."));
                a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                m.head.append(a)
            }));
        d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() => d[l](f, ...n))
    })
    ({key: "AIzaSyAir_aWxfb1MqD-4V3ErCchgD5S3H90Qdg", v: "weekly"});
</script>

<!--end::Custom Javascript-->
@stack('scripts')
<!--end::Javascript-->

<script>
    jQuery.event.special.touchstart = {
        setup: function (_, ns, handle) {
            if (ns.includes("noPreventDefault")) {
                this.addEventListener("touchstart", handle, {passive: false});
            } else {
                this.addEventListener("touchstart", handle, {passive: true});
            }
        }
    };
    jQuery.event.special.touchmove = {
        setup: function (_, ns, handle) {
            if (ns.includes("noPreventDefault")) {
                this.addEventListener("touchmove", handle, {passive: false});
            } else {
                this.addEventListener("touchmove", handle, {passive: true});
            }
        }
    };

    if (!isEmpty($.fn.dataTable)) {
        $.fn.dataTable.ext.errMode = function (settings, helpPage, message) {
            toastr.error(message);
        };
    }

    document.addEventListener('livewire:init', () => {
        Livewire.on('success', (message) => {
            toastr.success(message);
        });
        Livewire.on('error', (message) => {
            toastr.error(message);
        });

        Livewire.on('swal', (message, icon, confirmButtonText) => {
            if (typeof icon === 'undefined') {
                icon = 'success';
            }
            if (typeof confirmButtonText === 'undefined') {
                confirmButtonText = 'Ok, got it!';
            }
            Swal.fire({
                text: message,
                icon: icon,
                buttonsStyling: false,
                confirmButtonText: confirmButtonText,
                customClass: {
                    confirmButton: 'btn btn-primary'
                }
            });
        });
    });

    function isEmpty(value) {
        return (value == null || (typeof value === "string" && value.trim().length === 0));
    }

    $(document).ready(function () {

        $('body').on('click', 'a.delete-record-btn, button.delete-record-btn', function (e) {
            e.preventDefault();
            Swal.fire({
                text: "{{ __('Are you sure you want to delete this record?') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "{{ __('Yes, delete it!') }}",
                cancelButtonText: "{{ __('No, cancel!') }}",
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-active-light"
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    let recordId = $(e.currentTarget).data('record-id');
                    let recordInstance = $(e.currentTarget).data('record-instance');
                    let dtInstance = $(e.currentTarget).data('dt-instance');
                    let eventName = $(e.currentTarget).data('deleted-event-name');
                    let domInstance = $(e.currentTarget).data('dom-instance');

                    $.ajax({
                        url: '{{ route('delete.record') }}',
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            recordId: recordId,
                            recordInstance: recordInstance
                        },
                        success: function (response) {
                            if (response.success) {
                                toastr.success(response.message);
                                if (!isEmpty(dtInstance)) {
                                    window.LaravelDataTables[dtInstance].ajax.reload();
                                }

                                console.log(eventName);

                                if (!isEmpty(domInstance)) {
                                    $(domInstance).remove();
                                }

                                if (window.Livewire && !isEmpty(eventName)) {
                                    Livewire.dispatch(eventName, { photoId: recordId });
                                }
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function (response) {
                            toastr.error(response.responseJSON.message);
                        },
                    });
                }
            });
        })
    });

    function resetFormValues(formSelector) {
        $(formSelector).find('input.form-control').each(function () {
            $(this).val('');
        });

        $(formSelector).find('select.form-select').each(function () {
            $(this).val(null).trigger('change');
            $(this).val(null).trigger('change.select2');
        });
    }

    function parseQueryString(queryString) {
        // Remove the leading '?' if present
        if (queryString.startsWith('?')) {
            queryString = queryString.substring(1);
        }

        // Split the query string into key-value pairs
        let pairs = queryString.split('&');

        // Initialize an empty object to hold the parsed data
        let result = {};

        // Iterate over the key-value pairs
        pairs.forEach(function (pair) {
            // Split each pair into key and value
            let [key, value] = pair.split('=');

            // Decode the key and value
            key = decodeURIComponent(key);
            value = decodeURIComponent(value);

            // If the key already exists in the object, convert it to an array and add the new value
            if (key in result) {
                if (Array.isArray(result[key])) {
                    result[key].push(value);
                } else {
                    result[key] = [result[key], value];
                }
            } else {
                // Otherwise, just add the key-value pair to the object
                result[key] = value;
            }
        });

        // Return the resulting object
        return result;
    }
</script>
@include('layout/partials/_scripts/init-select')
@include('layout/partials/_scripts/init-clipboard')
@include('layout/partials/_scripts/init-datepicker')
@include('layout/partials/_scripts/init-dropzone')
@include('layout/partials/_scripts/init-dropzone-button')
@include('layout/partials/_scripts/init-modal-event')

@livewireScripts
@vite(['resources/js/dt-search.js'])
</body>
<!--end::Body-->
</html>
