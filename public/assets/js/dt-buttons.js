window._buildUrl = function (dt, action) {
    let url = dt.ajax.url() || '';
    let params = dt.ajax.params();
    params.action = action;

    return url + '?' + $.param(params);
};

document.addEventListener('DOMContentLoaded', function () {
    let oTable = $('table');
    oTable.on('select.dt', function (e, dt, type, indexes) {
        dt.rows({selected: true}).every(function (rowIdx, tableLoop, rowLoop) {
            var data = this.data();
            if (data.deleted_at == null) {
                dt.button('restore:name').disable();
                dt.button('forceDelete:name').disable();
                dt.button('forceDeleteSingle:name').disable();
            }
        });
    });

    oTable.on('deselect.dt', function (e, dt, type, indexes) {
        dt.rows({selected: true}).every(function (rowIdx, tableLoop, rowLoop) {
            var data = this.data();
            if (data.deleted_at == null) {
                dt.button('restore:name').disable();
                dt.button('forceDelete:name').disable();
                dt.button('forceDeleteSingle:name').disable();
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.add = {
        name: 'add',
        className: 'buttons-add btn-success',
        text: '<i class="bi bi-plus"></i> New',
        action: function (e, dt, button, config) {
            let uri = window.location.toString();
            if (uri.indexOf("?") > 0) {
                uri = uri.substring(0, uri.indexOf("?"));
            }
            window.location = uri + '/create';
        }
    };
});
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.export = {
        name: 'export',
        extend: 'collection',
        className: 'btn-primary',
        text: 'Export&nbsp;<span class="caret"/>',
        buttons: [
            {extend: 'csv', text: 'CSV'},
            {extend: 'excel', text: 'Excel'},
            {extend: 'pdf', text: 'PDF'}
        ]
    };
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.csv = {
        name: 'csv',
        className: 'buttons-csv btn-primary',
        titleAttr: 'Export as CSV',
        text: '<i class="bi bi-filetype-csv"></i>',
        action: function (e, dt, button, config) {
            window.location = _buildUrl(dt, 'csv');
        }
    };
});
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.excel = {
        name: 'excel',
        className: 'buttons-excel btn-primary',
        titleAttr: 'Export as Excel',
        text: '<i class="bi bi-file-earmark-excel"></i>',
        action: function (e, dt, button, config) {
            window.location = _buildUrl(dt, 'excel');
        }
    };
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.pdf = {
        name: 'pdf',
        className: 'buttons-pdf btn-primary',
        titleAttr: 'Export as PDF',
        text: '<i class="bi bi-file-pdf"></i>',
        action: function (e, dt, button, config) {
            window.location = _buildUrl(dt, 'pdf');
        }
    };
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.print = {
        name: 'print',
        className: 'buttons-print btn-primary',
        titleAttr: 'Print',
        text: '<i class="bi bi-printer"></i>',
        action: function (e, dt, button, config) {
            window.location = _buildUrl(dt, 'print');
        }
    };
});
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.reset = {
        name: 'reset',
        className: 'btn-primary',
        titleAttr: 'Reset',
        text: '<i class="bi bi-arrow-counterclockwise"></i>',
        action: function (e, dt, button, config) {
            $('.dataTable').find(':input').each(function () {
                $(this).val('');
            }).each(function (e) {
                let val = $.fn.dataTable.util.escapeRegex($(this).val());
                dt.table().column($(this).closest('th').index()).search(val ? val : '', false, true);
            });
            dt.search('').draw();
        }
    };
});
/**
 * DataTables reload button.
 *
 * -- Laravel Integration --
 *
 * Button::make('reload')
 *
 */
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.reload = {
        name: 'reload',
        className: 'btn-primary',
        titleAttr: 'Reload',
        text: '<i class="bi bi-arrow-repeat"></i>',
        action: function (e, dt, button, config) {
            dt.draw(false);
        },
        init: function (dt, node, config) {
            let instance = this;
            dt.on('processing.dt', (e, settings, processing) => {
                let button = $(node);

                if (processing) {
                    button.html('<i class="spinner-border spinner-border-sm" role="status">\n' +
                        '  <span class="visually-hidden">Loading...</span>\n' +
                        '</i>');
                } else {
                    button.html('<i class="bi bi-arrow-repeat"></i>');
                }

                button.attr('disabled', processing);
            });
        },
    };
});

/**
 * DataTables restore button.
 *
 * -- Laravel Integration --
 *
 * Button::make('restore')->text('Restore Selected Records')
 *
 */
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.restore = {
        name: 'restore',
        extend: 'selected',
        className: 'buttons-restore btn-success',
        text: '<i class="bi bi-undo"></i> Restore',
        action: function (e, dt, node, config) {
            let editor = config.editor || dt.editor();
            editor.remove(dt.rows({selected: true}).indexes(), {
                title: config.formTitle || 'Restore Record',
                message: function (e, dt) {
                    let row = dt.row({selected: true}).data();
                    let msg = row.DTE_Restore || 'Are you sure you want to restore record # ' + row.DT_RowId + '?'
                    return msg;
                },
                buttons: [
                    {
                        text: '<i class="bi bi-undo"></i> Restore',
                        className: 'btn btn-success btn-editor-restore',
                        action: function () {
                            this.submit(null, null, function (data) {
                                data.action = 'restore';
                            });
                        }
                    },
                    {
                        text: 'Cancel', className: 'btn ml-2', action: function () {
                            this.close();
                        }
                    }
                ]
            })
        }
    };
});

/**
 * DataTables duplicate button.
 *
 * -- Laravel Integration --
 *
 * Button::make('duplicate')
 *
 */
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.duplicate = {
        name: 'duplicate',
        extend: 'selected',
        className: 'buttons-duplicate btn-success',
        text: '<i class="bi bi-copy"></i> Duplicate',
        action: function (e, dt, node, config) {
            // Start in edit mode, and then change to create
            let editor = config.editor || dt.editor();
            editor.edit(dt.rows({selected: true}).indexes(), {
                title: config.formTitle || 'Duplicate Record',
                buttons: config.formButtons || [
                    {
                        text: '<i class="bi bi-copy"></i> Duplicate',
                        className: 'btn btn-success btn-editor-duplicate',
                        action: function () {
                            this.submit();
                        }
                    },
                    {
                        text: 'Cancel', className: 'btn ml-2', action: function () {
                            this.close();
                        }
                    }
                ]
            }).mode('create');
        }
    };
});

/**
 * DataTables duplicateSingle button.
 *
 * -- Laravel Integration --
 *
 * Button::make('duplicateSingle')
 *
 */
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.duplicateSingle = {
        name: 'duplicateSingle',
        extend: 'selectedSingle',
        className: 'buttons-duplicate btn-success',
        text: '<i class="bi bi-copy"></i> Duplicate',
        action: function (e, dt, node, config) {
            // Start in edit mode, and then change to create
            let editor = config.editor || dt.editor();
            editor.edit(dt.rows({selected: true}).indexes(), {
                title: config.formTitle || 'Duplicate Record',
                buttons: config.formButtons || [
                    {
                        text: '<i class="bi bi-copy"></i> Duplicate',
                        className: 'btn btn-success btn-editor-duplicate',
                        action: function () {
                            this.submit();
                        }
                    },
                    {
                        text: 'Cancel', className: 'btn ml-2', action: function () {
                            this.close();
                        }
                    }
                ]
            }).mode('create');
        }
    };
});

/**
 * DataTables forceDelete button.
 *
 * -- Laravel Integration --
 *
 * Button::make('forceDelete')->text('Permanently Delete Selected Records')
 *
 */
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.forceDelete = {
        name: 'forceDelete',
        extend: 'selected',
        className: 'buttons-force-delete btn-danger',
        text: '<i class="bi bi-trash"></i> Force Delete',
        action: function (e, dt, node, config) {
            let editor = config.editor || dt.editor();
            editor.remove(dt.rows({selected: true}).indexes(), {
                title: config.formTitle || 'Force Delete Record(/s)',
                message: function (e, dt) {
                    let data = dt.rows(e.modifier()).data();
                    let rows = data[0].hasOwnProperty('DTE_Remove') ? data.pluck('DTE_Remove') : data.pluck('DT_RowId')
                    return 'Are you sure you want to force delete the ' +
                        'following record(s)? <ul><li>' + rows.join('</li><li>') + '</li></ul>';
                },
                buttons: [
                    {
                        text: '<i class="bi bi-trash"></i> Delete',
                        className: 'btn btn-danger btn-editor-remove',
                        action: function () {
                            this.submit(null, null, function (data) {
                                data.action = 'forceDelete';
                            });
                        }
                    },
                    {
                        text: 'Cancel', className: 'btn ml-2', action: function () {
                            this.close();
                        }
                    }
                ]
            });
        }
    };
});

/**
 * DataTables forceDeleteSingle button.
 *
 * -- Laravel Integration --
 *
 * Button::make('forceDeleteSingle')->text('Permanently Delete Selected Record')
 *
 */
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.forceDeleteSingle = {
        name: 'forceDeleteSingle',
        extend: 'selectedSingle',
        className: 'buttons-force-delete btn-danger',
        text: '<i class="bi bi-trash"></i> Force Delete',
        action: function (e, dt, node, config) {
            let editor = config.editor || dt.editor();
            editor.remove(dt.rows({selected: true}).indexes(), {
                title: config.formTitle || 'Force Delete Record',
                message: function (e, dt) {
                    let row = dt.row({selected: true}).data();
                    let msg = row.DTE_Remove || 'Are you sure you want to force delete record # ' + row.DT_RowId + '?'
                    return msg;
                },
                buttons: [
                    {
                        text: '<i class="bi bi-trash"></i> Delete',
                        className: 'btn btn-danger btn-editor-remove',
                        action: function () {
                            this.submit(null, null, function (data) {
                                data.action = 'forceDelete';
                            });
                        }
                    },
                    {
                        text: 'Cancel', className: 'btn ml-2', action: function () {
                            this.close();
                        }
                    }
                ]
            });
        }
    };
});


document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.url = {
        name: 'url',
        extend: 'selectedSingle',
        className: 'buttons-url',
        text: 'URL Action (change me)',
        action: function (e, dt, node, config) {
            let data = dt.row({selected: true}).data();
            let key = config.data || 'DTE_URL';
            let url = data[key] || '#';

            if (config.target == '_blank') {
                window.open(url, '_blank')
            } else {
                window.location = url;
            }
        }
    };
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.ajax = {
        name: 'ajax',
        extend: 'selectedSingle',
        className: 'buttons-ajax',
        text: 'Ajax Action (Change Me)',
        action: function (e, dt, node, config) {
            let data = dt.row({selected: true}).data();
            let url = data[(config.data || 'DTE_AJAX')] || '';
            let method = config.method || 'POST';

            if (config.hasOwnProperty('confirmation')) {
                if (! confirm(config.confirmation)) {
                    if (config.hasOwnProperty('onCancel')) config.onCancel();

                    return false;
                }
            }

            $.ajax({
                url: url,
                method: method,
                data: data
            }).done(response => {
                if (config.hasOwnProperty('onSuccess')) config.onSuccess(response)

                dt.draw();
            }).fail(err => {
                if (config.hasOwnProperty('onError')) config.onError(err)
            })
        }
    };
});

/**
 * DataTables Batch Ajax action button.
 *
 * -- Laravel Integration --
 *
 * Button::make('ajaxBatch')
 *     ->text('Restore')
 *     ->url(route('batch-restore-action-url'))
 *     ->confirmation('Generic confirmation message.') // Optional if you want confirmation before proceeding.
 *     ->onCancel('function(response) { alert('confirmation cancelled') }')
 *     ->onSuccess('function(response) { alert('success') }')
 *     ->onError('function(err) { alert('error') }')
 *
 */
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.ajaxBatch = {
        name: 'ajaxBatch',
        extend: 'selected',
        className: 'buttons-ajax',
        text: 'Ajax Batch Action (Change Me)',
        action: function (e, dt, node, config) {
            let selected = dt.rows({selected: true}).data();
            let formData = { data: [] };
            for (i = 0; i < selected.count(); i++) {
                formData.data.push(selected[i]);
            }

            if (config.hasOwnProperty('confirmation')) {
                if (! confirm(config.confirmation)) {
                    if (config.hasOwnProperty('onCancel')) config.onCancel();

                    return false;
                }
            }

            let url = config.url || '';
            let method = config.method || 'POST';

            $.ajax({
                url: url,
                method: method,
                data: formData
            }).done(response => {
                if (config.hasOwnProperty('onSuccess')) config.onSuccess(response);

                dt.draw();
            }).fail(err => {
                if (config.hasOwnProperty('onError')) config.onError(err);
            })
        }
    };
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.toggleScope = {
        name: 'toggleScope',
        className: 'buttons-toggle',
        text: '<i class="bi bi-square"></i> Toggle',
        action: function (e, dt, node, config) {
            node.find('i').toggleClass('bi-check-square').toggleClass('bi-square');

            let scope = config.scope;
            let key = config.key || 'scopes';
            dt.on('preXhr.' + scope, (e, conf, data) => {
                data[key] = data[key] || {};
                data[key][scope] = node.find('i.bi-check-square').length
            });

            dt.draw();
        }
    };
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.buttons.withTrashed = {
        name: 'withTrashed',
        className: 'buttons-toggle',
        text: '<i class="bi bi-square"></i> Show Deleted',
        action: function (e, dt, node, config) {
            node.find('i').toggleClass('fa-check-square').toggleClass('fa-square');

            let key = config.key || 'scopes';
            dt.on('preXhr.withTrashed', (e, conf, data) => {
                data[key] = data[key] || {};
                data[key].withTrashed = node.find('i.fa-check-square').length
            });

            dt.draw();
        }
    };

    $.fn.dataTable.ext.buttons.onlyTrashed = {
        name: 'onlyTrashed',
        className: 'buttons-toggle',
        text: '<i class="bi bi-square"></i> Only Deleted',
        action: function (e, dt, node, config) {
            node.find('i').toggleClass('fa-check-square').toggleClass('fa-square');

            let key = config.key || 'scopes';
            dt.on('preXhr.onlyTrashed', (e, conf, data) => {
                data[key] = data[key] || {};
                data[key].onlyTrashed = node.find('i.fa-check-square').length
            });

            dt.draw();
        }
    };
});

document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.render.badge = function (badgeType) {
        return function (d, type, row) {
            if (!badgeType) {
                badgeType = 'info';
            }

            return '<span class="badge badge-' + badgeType + '">' + d + '</span>'
        };
    };

    $.fn.dataTable.render.boolean = function () {
        return function (d) {
            let mode = 'danger';
            let label = "N";
            if (d || "1" === d) {
                mode = 'success';
                label = "Y";
            }

            return '<span class="badge badge-' + mode + '">' + label + '</span>'
        };
    };


    $.fn.dataTable.render.suffix = function (suffix) {
        return function (d) {
            return d + ' ' + suffix;
        };
    };

    $.fn.dataTable.render.prefix = function (prefix) {
        return function (d) {
            return prefix + ' ' + d;
        };
    };

});


$.extend(true, DataTable.defaults, {
    dom:
        "<'row'<'col-sm-12 mb-4'B>>" +
        "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
        "<'row'<'col-sm-12'tr>>" +
        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
});

$.extend(true, DataTable.Buttons.defaults, {
    dom: {
        buttonLiner: {
            tag: ''
        },
    },
});