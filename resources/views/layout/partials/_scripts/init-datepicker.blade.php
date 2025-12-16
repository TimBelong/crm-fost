<script>
    let dateTimePickerGlobalOptions = {
        locale: '{{ app()->getLocale() }}',
        enableTime: true,
        noCalendar: false,
        altInput: true,
        altFormat: "d.m.Y H:i",
        dateFormat: "Y-m-d H:i",
    };

    let datePickerGlobalOptions = {
        locale: '{{ app()->getLocale() }}',
        enableTime: false,
        noCalendar: false,
        altInput: true,
        altFormat: "d.m.Y",
        dateFormat: "Y-m-d",
    };

    let dateRangePickerGlobalOptions = {
        locale: '{{ app()->getLocale() }}',
        mode: "range",
        enableTime: false,
        altInput: true,
        noCalendar: false,
        altFormat: "d.m.Y",
        dateFormat: "Y-m-d",
    };

    let timePickerGlobalOptions = {
        locale: '{{ app()->getLocale() }}',
        enableTime: true,
        noCalendar: true,
        altInput: true,
        altFormat: "H:i",
        dateFormat: "H:i",
        time_24hr: true,
    };

    function initGlobalDateRangeTimePicker(selector) {
        let pickerOptions = dateRangePickerGlobalOptions;
        if (selector.attr('data-saved-date') && selector.attr('data-saved-date') != 'null') {
            pickerOptions.defaultDate = [selector.attr('data-saved-date-from'), selector.attr('data-saved-date-to')];
        } else {
            pickerOptions.defaultDate = null;
        }

        if (!isEmpty(selector.data('change-event-name'))) {
            pickerOptions.onChange = function (selectedDates, dateStr, instance) {
                console.log(dateStr);
                Livewire.dispatch(selector.data('change-event-name'), [dateStr]);
            }
        }

        selector.flatpickr(pickerOptions);
    }

    function initGlobalDateTimePicker(selector) {
        let pickerOptions = dateTimePickerGlobalOptions;
        if (selector.attr('data-saved-date') && selector.attr('data-saved-date') != 'null') {
            pickerOptions.defaultDate = selector.attr('data-saved-date');
        } else {
            pickerOptions.defaultDate = null;
        }

        if (!isEmpty(selector.data('event-name'))) {
            pickerOptions.onChange = function (selectedDates, dateStr, instance) {
                Livewire.dispatch(selector.data('event-name'), [dateStr]);
            }
        }

        selector.flatpickr(pickerOptions);
    }

    function initGlobalDatePicker(selector, updateEvent) {
        let pickerOptions = datePickerGlobalOptions;

        if (selector.attr('data-saved-date') && selector.attr('data-saved-date') != 'null') {
            pickerOptions.defaultDate = selector.attr('data-saved-date');

        } else {
            pickerOptions.defaultDate = null;
        }

        pickerOptions.onChange = function (selectedDates, dateStr, instance) {
            const visitId = selector.data('visit-id');
            if (visitId) {
                console.log(visitId, dateStr);
                Livewire.dispatch(selector.data('event-name'), [visitId, dateStr]);
            } else {
                console.log(dateStr);
                Livewire.dispatch(selector.data('event-name'), [dateStr]);
            }
        }

        selector.flatpickr(pickerOptions);
    }

    function initGlobalTimePicker(selector) {
        let pickerOptions = timePickerGlobalOptions;

        if (selector.attr('data-saved-time') && selector.attr('data-saved-time') != 'null') {
            pickerOptions.defaultDate = selector.attr('data-saved-time');
        } else {
            pickerOptions.defaultDate = null;
        }

        pickerOptions.onChange = function (selectedDates, timeStr, instance) {
            const modelId = selector.data('model-id');
            Livewire.dispatch(selector.data('event-name'), [timeStr, modelId]);
        };

        selector.flatpickr(pickerOptions);
    }

    function isDateRangePicker(element) {
        return element && element.tagName === 'INPUT' && element.hasAttribute('data-control') && element.getAttribute('data-control') === 'daterange-picker';
    }

    function isDateTimePicker(element) {
        return element && element.tagName === 'INPUT' && element.hasAttribute('data-control') && element.getAttribute('data-control') === 'datetime-picker';
    }

    function isDatePicker(element) {
        return element && element.tagName === 'INPUT' && element.hasAttribute('data-control') && element.getAttribute('data-control') === 'datepicker';
    }

    function isTimePicker(element) {
        return element && element.tagName === 'INPUT' && element.hasAttribute('data-control') && element.getAttribute('data-control') === 'time-picker';
    }

    function initDatePickerElement(element) {
        if (isDateRangePicker(element)) {
            initGlobalDateRangeTimePicker($(element));
        }

        if (isDateTimePicker(element)) {
            initGlobalDateTimePicker($(element));
        }

        if (isDatePicker(element)) {
            initGlobalDatePicker($(element));
        }

        if (isTimePicker(element)) {
            initGlobalTimePicker($(element));
        }
    }

    document.addEventListener('livewire:initialized', function () {
        $('input[data-plugin="flatpickr"]').each(function () {
            initDatePickerElement(this);
        });

        Livewire.hook('morph.updated', ({el, component}) => {
            setTimeout(() => {
                initDatePickerElement(el);
            }, 100);
        });

        Livewire.hook('element.init', ({component, el}) => {
            initDatePickerElement(el);
        })
    });
</script>