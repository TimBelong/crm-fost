<script>
    $(document).ready(function () {
        Livewire.on('comments.{{$container}}.delete-confirmation', (id) => {
            Swal.fire({
                title: '{{ __('Are you sure?') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '{{ __('Yes, delete it!') }}',
                cancelButtonText: '{{ __('Cancel') }}',
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('comments.{{$container}}.delete-confirmed', id);
                }
            });
        });
    })
</script>