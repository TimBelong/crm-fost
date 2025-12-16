<script>
    function selectDataTerm(params) {
        return {q: params.term, page: params.page};
    }

    function processResults(data, params) {
        params.page = params.page || 1;

        return {
            results: data.results,
            pagination: {
                more: (params.page * 20) < data.total_count
            }
        };
    }

    function formatSelectItem(item) {
        let result = '';

        if (item.loading) {
            return item.text;
        }

        if (item.hasOwnProperty('id') && item.hasOwnProperty('text')) {
            result = item.text;
        } else if (item.hasOwnProperty('id') && !item.hasOwnProperty('text')) {
            result = item.id;
        } else if (!item.hasOwnProperty('id') && item.hasOwnProperty('text')) {
            result = item.text;
        }

        return result;
    }

    function formatSelectItemSelection(item) {
        let result = '';

        if (item.selected) {
            return formatSelectItem(item);
        }

        if (item.hasOwnProperty('id') && item.hasOwnProperty('text')) {
            result = item.text;
        } else if (item.hasOwnProperty('id') && !item.hasOwnProperty('text')) {
            result = item.id;
        } else if (!item.hasOwnProperty('id') && item.hasOwnProperty('text')) {
            result = item.text;
        }

        return result;
    }

    function initGlobalAjaxSelect2(element, route) {
        const index = element.attr('data-index') || null;
        let selectData = null;

        if (!isEmpty(element.data('depends-on-select')) && !isEmpty(element.data('depends-on-param'))) {
            let dependedSelects = element.data('depends-on-select').split(',');
            let dependedParams = element.data('depends-on-param').split(',');
            let dependedValues = [];

            selectData = function (params) {
                let data = {q: params.term, page: params.page};

                for (let i = 0; i < dependedSelects.length; i++) {
                    let dependedSelect = $(dependedSelects[i].trim());
                    let dependedParam = dependedParams[i].trim();
                    let dependedValue = dependedSelect.val();
                    data[dependedParam] = dependedValue;
                }

                return data;
            };
        } else {
            selectData = function (params) {
                return {q: params.term, page: params.page};
            };
        }

        let selectOptions = {
            ajax: {
                url: element.data('route'),
                dataType: 'json',
                data: selectData,
                delay: 100,
                processResults: processResults
            },
            templateResult: formatSelectItem,
            templateSelection: formatSelectItemSelection,
            allowClear: element.data('allow-clear') === 'false' ? false : true,
        };

        if (!isEmpty(element.data('dropdown-parent'))) {
            selectOptions.dropdownParent = $(element.data('dropdown-parent'));
        }

        element.select2(selectOptions);

        element.on('select2:select', function (e) {
            var data = e.params.data;
            var selectedValue = $(this).val();

            Livewire.dispatch(element.data('event-name'), [data.id, data.text, selectedValue, index]);
        });

        if (!isEmpty(element.data('event-name-unselect'))) {
            element.on('select2:unselect', function (e) {
                var data = e.params.data;
                var selectedValue = $(this).val();
                var id = null;

                if (!isEmpty(data.id)) {
                    id = data.id;
                }
                Livewire.dispatch(element.data('event-name-unselect'), [id, null, null, index]);
            });
        }

        if (!isEmpty(element.data('create-event-name'))) {
            element.on('select2:open', function() {
                $('.select2-search__field').off('keydown.customEnter').on('keydown.customEnter', function(e) {
                    var enterBtn = 13;
                    if (e.which === enterBtn && $(this).val().trim() !== '') {
                        e.preventDefault();
                        e.stopPropagation();

                        Livewire.dispatch(element.data('create-event-name'), { activityName: $(this).val().trim() });
                        $(this).val('');
                        element.select2('close');
                    }
                });
            });
        }

        if (!isEmpty(element.data('create-event-name'))) {
            element.on('select2:open', function() {
                $('.select2-search__field').off('keydown.customEnter').on('keydown.customEnter', function(e) {
                    var enterBtn = 13;
                    if (e.which === enterBtn && $(this).val().trim() !== '') {
                        e.preventDefault();
                        e.stopPropagation();

                        Livewire.dispatch(element.data('create-event-name'), { dataName: $(this).val().trim() });
                        $(this).val('');
                        element.select2('close');
                    }
                });
            });
        }
    }

    function initGlobalSelect2(element) {
        const index = element.attr('data-index') || null;

        let selectOptions = {
            placeholder: element.data('placeholder'),
            allowClear: element.data('allow-clear') === 'false' ? false : true,
            minimumResultsForSearch: Infinity
        };

        if (!isEmpty(element.data('dropdown-parent'))) {
            selectOptions.dropdownParent = $(element.data('dropdown-parent'));
        }

        element.select2(selectOptions);

        element.on('select2:select', function (e) {
            var data = e.params.data;
            Livewire.dispatch(element.data('event-name'), [data.id, data.text, index]);
        });

        if (!isEmpty(element.data('event-name-unselect'))) {
            element.on('select2:unselect', function (e) {
                var data = e.params.data;
                var id = null;

                if (!isEmpty(data.id) && element[0].multiple) {
                    id = data.id;
                }
                Livewire.dispatch(element.data('event-name-unselect'), [id, null, index]);
            });
        }
    }

    function isSelect2(element) {
        return element && element.tagName === 'SELECT' && element.hasAttribute('data-control') && element.getAttribute('data-control') === 'select2';
    }

    function isAjaxSelect2(element) {
        return isSelect2(element) && element.hasAttribute('data-route');
    }

    function initSelect2Element(element) {
        if (isAjaxSelect2(element)) {
            initGlobalAjaxSelect2($(element));
        } else if (isSelect2(element)) {
            initGlobalSelect2($(element));
        }
    }

    document.addEventListener('livewire:initialized', function () {
        document.querySelectorAll('select').forEach(function (element) {
            initSelect2Element(element);
        });

        Livewire.hook('morph.updated', ({el, component}) => {
            setTimeout(() => {
                initSelect2Element(el);
            }, 100);
        });

        Livewire.hook('element.init', ({component, el}) => {
            initSelect2Element(el);
        })
    });
</script>