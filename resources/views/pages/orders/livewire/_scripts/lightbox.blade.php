<script>
    document.addEventListener('DOMContentLoaded', function () {

        var lightboxes = {};

        lightboxes[{{ $order->getId() }}] = {
            "before": new FsLightbox(),
            "after": new FsLightbox()
        };
        lightboxes[{{ $order->getId() }}].before.props.sources = @json($order->visitFilesBeforeUrls());
        lightboxes[{{ $order->getId() }}].before.props.type = 'image';
        lightboxes[{{ $order->getId() }}].after.props.sources = @json($order->visitFilesAfterUrls());
        lightboxes[{{ $order->getId() }}].after.props.type = 'image';

        function openLightbox(event) {
            var orderId = $(event.target).data('relation-id');
            var type = $(event.target).data('type');
            var sourceIndex = $(event.target).data('source-index') !== undefined ? $(event.target).data('source-index') : 0;
            lightboxes[orderId][type].open(sourceIndex);
        }

        document.querySelectorAll('.photos-thumbnail').forEach(thumbnail => {
            thumbnail.addEventListener('click', openLightbox);
        });
    });
</script>