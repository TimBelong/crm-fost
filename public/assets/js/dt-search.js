$(document).ready(function () {

    function dtSearchProcessing(dtContainer) {
        if (dtContainer === typeof undefined) {
            dtContainer = '#dt-container';
        }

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

        if (containerSelector === typeof undefined) {
            containerSelector = '#dt-container';
        }

        $(containerSelector).DataTable().ajax.reload();
    }

    $('body').on('click', '#dt-search-button', function (e) {
        e.preventDefault();
        dtSearchProcessing($(this).attr('data-dt-container'));
        return false;
    });

    $('body').on('click', '#dt-reset-button', function (e) {
        e.preventDefault();
        searchFormReset($(this).attr('data-dt-container'), '#search-form');
        return false;
    });
});
