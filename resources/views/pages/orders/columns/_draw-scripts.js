// Initialize KTMenu
KTMenu.init();

$('body .dt-dph-select').on('change', function () {
    var id = $(this).data('order-id');
    var value = $(this).val();
    var url = $(this).data('url');
    var csrf = $(this).data('csrf');

    $.ajax({
        url: url,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf
        },
        data: {
            id: id,
            dph: value
        },
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function (response) {
            toastr.error(response.responseJSON.message);
        }
    });
});

$('body .dt-order-order').on('input', function (e) {

    var id = $(this).data('order-id');
    var value = $(this).val();
    var url = $(this).data('url');
    var csrf = $(this).data('csrf');

    $.ajax({
        url: url,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf
        },
        data: {
            id: id,
            row_order: value
        },
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function (response) {
            toastr.error(response.responseJSON.message);
        }
    });
});