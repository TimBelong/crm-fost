<div class="row">
    @if(!empty($order->visitFilesBeforeUrls()))
        <div id="carouselBefore{{ $order->getId() }}" class="carousel slid mt-5">
            <div class="row">
                @foreach($order->visitFilesBeforeUrls() as $index => $url)
                    <div class="col-1">
                        <div style="background-image: url({{ $url }}); height: 50px; background-repeat: round; cursor: pointer"
                             class="photos-thumbnail w-100 cursor-pointer"
                             alt="Before Photo" data-type="before"
                             data-order-id="{{ $order->getId() }}"
                             data-source-index="{{ $index }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="d-flex justify-content-center mt-10">
            <img src="{{ asset('assets/media/product/6.png') }}" alt="No Photos"
                 class="img-fluid">
        </div>
    @endif
</div>

