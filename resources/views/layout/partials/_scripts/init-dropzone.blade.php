<script>

    function initDropzone(dropzoneElement) {

        var target = document.querySelector(dropzoneElement.getAttribute('data-block-ui-selector'));
        var uploadRoute = dropzoneElement.getAttribute('data-upload-route');
        var fileType = dropzoneElement.getAttribute('data-file-type');
        var completeEvent = dropzoneElement.getAttribute('data-complete-event');
        var afterCompleteEvent = dropzoneElement.getAttribute('data-after-complete-event');

        var dzBlockUI = KTBlockUI.getInstance(target)

        if (isEmpty(dzBlockUI)){
            var dzBlockUI = new KTBlockUI(target, {
                message: '<div class="blockui-message"><span class="spinner-border text-primary"></span> {{ __('Loading...') }} </div>',
            });
        }

        var mainFileDropzone = new Dropzone(dropzoneElement, { // Make the whole body a dropzone
            url: uploadRoute, // Set the url for your upload script location
            parallelUploads: 1,
            uploadMultiple: false,
            maxFilesize: 30, // Max filesize in MB
            disablePreviews: true,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        mainFileDropzone.on("sending", function (file, xhr, formData) {
            formData.append('type', fileType);
            dzBlockUI.block();
        });

        // Hide the total progress bar when nothing"s uploading anymore
        mainFileDropzone.on("complete", function (file) {
            let response = JSON.parse(file.xhr.response);

            if (!isEmpty(completeEvent)) {
                Livewire.dispatch(completeEvent, [response.uuid]);

                if (isEmpty(afterCompleteEvent)) {
                    dzBlockUI.release();
                }
            }

            if (!isEmpty(afterCompleteEvent)) {
                Livewire.on(afterCompleteEvent, (file) => {
                    dzBlockUI.release();
                });
            }
        });
    }

    $(document).ready(function () {
        // Init Dropzone
        var dropzoneElements = document.querySelectorAll('[data-plugin="dropzone"]');
        dropzoneElements.forEach(function (element) {
            initDropzone(element);
        });
    });
</script>