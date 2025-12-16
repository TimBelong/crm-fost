$(document).ready(function () {

    function dtSearchProcessing(dtContainer) {
        $(dtContainer).DataTable().ajax.reload();
    }

    function resetFormValues(formSelector) {
        $(formSelector).find('input.form-control').each(function () {
            $(this).val('');
        });

        $(formSelector).find('select.form-control').each(function () {
            $(this).val([]).trigger('change');
        });
    }

    function hideModal(selector) {
        let myModal = document.getElementById(selector);
        let modal = new bootstrap.Modal(myModal);
        modal.hide();
    }

    function searchFormReset(containerSelector, formSelector) {
        resetFormValues(formSelector);
        $(containerSelector).DataTable().ajax.reload();
    }

    $('body').on('click', '#dt-search-button', function (e) {
        e.preventDefault();
        dtSearchProcessing('#dt-container');
        return false;
    });

    $('body').on('click', '#dt-reset-button', function (e) {
        e.preventDefault();
        let dtContainer = $(this).attr('data-dt-container');
        if (isEmpty(dtContainer)) {
            dtContainer = '#dt-container';
        }

        searchFormReset(dtContainer, '#search-form');
        return false;
    });
});
