// Initialize KTMenu
KTMenu.init();

// Add click event listener to delete buttons
$('[data-kt-action="delete_row"]').each(function (index, element) {
    element.addEventListener('click', function (e) {
        Swal.fire({
            text: element.getAttribute('data-confirm-text') || 'Are you sure you want to delete this record?',
            icon: 'warning',
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: element.getAttribute('data-confirm-yes') || 'Yes',
            cancelButtonText: element.getAttribute('data-confirm-no') || 'No',
            customClass: {
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary',
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('client.branch.delete', [this.getAttribute('data-branch-id')]);
            }
        });
    });
});