@php
    use App\Models\Orders;

    /**
     * @var Orders $order
     */
@endphp

<style>
    .pdf_images_table th{
        padding: 0px 10px;
        border: 1px solid #F1F1F4;
        text-align: left;
        font-size: 12px;
    }

    .pdf_images_table{
        width: 100%;
        border-collapse: collapse;
        margin: 20px auto;
    }

    .pdf_images_table td,
    .pdf_images_table th{
        padding: 10px;
    }

    img{
        display: block;
        margin: 0 auto;
        width: 320px;
        height: 220px;
        border-radius: 2px
    }

    .divider{
        margin-bottom: 25px;
        background-color: #1B84FF;
        width: 70px;
        height: 2px;
    }

    .title h1,
    .title h2,
    .title h3,
    .title h4{
        color: #262431;
    }
    .title h1{
        font-size: 20px;
    }

    .title h2{
        font-size: 16px;
    }

    ul {
        list-style: none;
        margin-left: -40px;
    }
    ul li {
        position: relative;
        padding-left: 20px;
        font-size: 14px;

    }
    ul li::before {
        content: "•";
        position: absolute;
        left: 0;
        top: -2px;
        color: #1B84FF;
        font-size: 18px;
    }
</style>

<div class="title">
    <h3>{{ __('Order Number') }}: {{ $order->getOrderNumber() }}</h3>
    <div class="divider"></div>
</div>

<div>
    <div class="title">
        <h4>{{__('Photos before')}}</h4>
    </div>

    <table class="pdf_images_table">
        @foreach ($order->visitFilesBefore as $index => $file)
            @if ($index % 2 == 0)
                <tr>
                    @endif
                    <td style="vertical-align: top; padding: 10px;">
                        <div>
                            <img src="{{ public_path($file->getUrl()) }}">
                        </div>
                        <div class="comments-section">
                            @if ($file->comments->isEmpty())
                                <ul >
                                    <li>{{(__('No comments yet.'))}}</li>
                                </ul>
                            @else
                                <ul>
                                    @foreach ($file->comments as $comment)
                                        <li>
                                            <strong>{{ $comment->user->name }}:</strong>
                                            {{ $comment->content }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </td>
                    @if ($index % 2 == 2)
                </tr>
            @endif
        @endforeach
    </table>
</div>

<div>
    <div class="title">
        <h4>{{__('Photos after')}}</h4>
    </div>
    <table class="pdf_images_table">
        @foreach ($order->visitFilesAfter as $index => $file)
            @if ($index % 2 == 0)
                <tr>
                    @endif
                    <td style="vertical-align: top; padding: 10px;">
                        <div>
                            <img src="{{ public_path($file->getUrl()) }}">
                        </div>
                        <div class="comments-section">
                            @if ($file->comments->isEmpty())
                                <ul >
                                    <li>{{(__('No comments yet.'))}}</li>
                                </ul>
                            @else
                                <ul>
                                    @foreach ($file->comments as $comment)
                                        <li>
                                            <strong>{{ $comment->user->name }}:</strong>
                                            {{ $comment->content }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </td>
                    @if ($index % 2 == 2)
                </tr>
            @endif
        @endforeach
    </table>
</div>


<div>
    <div class="title">
        <h4>{{__('Main file')}}</h4>
    </div>
    <h5>{{__('Comments')}}</h5>

    <ul>
        @foreach ($order->file->comments as $comment)
            <li>
                {{ $comment->created_at }} -
                {{ $comment->user->name }}:
                {{ $comment->content }}
            </li>
        @endforeach

        @if ($order->file->comments->isEmpty())
                <li>{{(__('No comments yet.'))}}</li>
        @endif
    </ul>
</div>
