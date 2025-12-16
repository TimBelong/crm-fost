<script>
    function initDropzoneButton(dropzoneElement) {
        var attachmentsDropzone = new Dropzone(dropzoneElement, { // Make the whole body a dropzone
            url: "{{ route('files.store-photos') }}", // Set the url for your upload script location
            parallelUploads: 1,
            uploadMultiple: false,
            maxFilesize: 30, // Max filesize in MB
            disablePreviews: true, // Disable preview of files
            clickable: '#' + dropzoneElement.id + " .dropzone-select", // Define the element that should be used as click trigger to select files.
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        attachmentsDropzone.element.querySelector("button[type=submit]").addEventListener("click", function (e) {
            // Make sure that the form isn't actually being sent.
            e.preventDefault();
            e.stopPropagation();
            attachmentsDropzone.processQueue();
        });

        attachmentsDropzone.on("sending", function (file, xhr, formData) {
            formData.append("relation_id", $(dropzoneElement).data('relation-id'));
            formData.append("type", $(dropzoneElement).data('file-type'));
            formData.append("relation_type", $(dropzoneElement).data('relation-type'));
            formData.append("relation_files", $(dropzoneElement).data('relation-files'));
            formData.append("thumbnail_selector", $(dropzoneElement).data('thumbnail-selector'));
            formData.append("order_status", $(dropzoneElement).data('order-status') ?? '');
            $(dropzoneElement).find('.indicator-progress').removeClass('d-none');
            $(dropzoneElement).find('.indicator-progress').addClass('d-inline-block');
            $(dropzoneElement).find('.indicator-label').addClass('d-none');
        });

        // Hide the total progress bar when nothing"s uploading anymore
        attachmentsDropzone.on("complete", function (file) {
            let response = JSON.parse(file.xhr.response);

            Livewire.dispatch('photo.uploaded', {
                fileUuid: response.uuid,
                type: $(dropzoneElement).data('file-type'),
                status: $(dropzoneElement).data('order-status'),
                relationId: $(dropzoneElement).data('relation-id'),
                relationType: $(dropzoneElement).data('relation-type'),
            });
            $(dropzoneElement).find('.indicator-progress').addClass('d-none');
            $(dropzoneElement).find('.indicator-progress').removeClass('d-inline-block');
            $(dropzoneElement).find('.indicator-label').removeClass('d-none');

            document.dispatchEvent(new CustomEvent('files-uploaded-' + response.type, {
                detail: response
            }));
        });
    }

    document.addEventListener('livewire:initialized', function () {
        document.querySelectorAll('[data-dropzone-type="button"]').forEach(function (element) {
            initDropzoneButton(element);
        });

        Livewire.hook('element.init', ({component, el}) => {
            if (component.name === 'files.upload-form') {
                try {
                    initDropzoneButton($(el).find('[data-dropzone-type="button"]')[0]);
                } catch (e) {
                    console.log(e);
                }
            }
        })
    });
</script>