@php use App\Enums\FileTypes; @endphp
<script>
    // set the dropzone container attachmentsDzId
    const attachmentsDzId = "#dropzonejs_multiple_file_upload";
    const attachmentsDz = document.querySelector(attachmentsDzId);

    // set the preview element template
    var previewNode = attachmentsDz.querySelector(".dropzone-item");
    previewNode.id = "";
    var previewTemplate = previewNode.parentNode.innerHTML;
    previewNode.parentNode.removeChild(previewNode);

    var attachmentsDropzone = new Dropzone(attachmentsDzId, { // Make the whole body a dropzone
        url: "{{ route('files.store') }}", // Set the url for your upload script location
        parallelUploads: 1,
        uploadMultiple: false,
        maxFilesize: 30, // Max filesize in MB
        previewTemplate: previewTemplate,
        previewsContainer: attachmentsDzId + " .dropzone-items", // Define the container to display the previews
        clickable: attachmentsDzId + " .dropzone-select", // Define the element that should be used as click trigger to select files.
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    attachmentsDropzone.on("addedfile", function (file) {
        // Hookup the start button
        const dropzoneItems = attachmentsDz.querySelectorAll('.dropzone-item');
        dropzoneItems.forEach(dropzoneItem => {
            dropzoneItem.style.display = '';
        });
    });

    // Update the total progress bar
    attachmentsDropzone.on("totaluploadprogress", function (progress) {
        const progressBars = attachmentsDz.querySelectorAll('.progress-bar');
        progressBars.forEach(progressBar => {
            progressBar.style.width = progress + "%";
        });
    });

    attachmentsDropzone.on("sending", function (file, xhr, formData) {
        // Show the total progress bar when upload starts
        const progressBars = attachmentsDz.querySelectorAll('.progress-bar');
        progressBars.forEach(progressBar => {
            progressBar.style.opacity = "1";
        });


        formData.append('type', '{{ FileTypes::INVOICE }}');
    });

    // Hide the total progress bar when nothing"s uploading anymore
    attachmentsDropzone.on("complete", function (file) {
        const progressBars = attachmentsDz.querySelectorAll('.dz-complete');

        setTimeout(function () {
            progressBars.forEach(progressBar => {
                progressBar.querySelector('.progress-bar').style.opacity = "0";
                progressBar.querySelector('.progress').style.opacity = "0";
            });
        }, 300);

        let response = JSON.parse(file.xhr.response);
        Livewire.dispatch('invoice.file.attachments.uploaded', [response.uuid]);
    });
</script>