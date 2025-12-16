@php
    use Illuminate\Support\Facades\Auth;
    use Carbon\Carbon;
    use App\Models\Files;
    use Illuminate\Database\Eloquent\Collection;
@endphp
@php @endphp
@php
    /**
     * @var Files[]|Collection $files
     */
@endphp
<style>
    .pdf_table{
        border-collapse: collapse;
        border-radius: 5px;
        width: 100%;
    }

    .pdf_table tr:nth-of-type(odd){
        background: #F9F9F9;
    }

    .pdf_table td,
    .pdf_table th,
    .pdf_images_table th{
        padding: 0px 10px;
        border: 1px solid #F1F1F4;
        text-align: left;
        font-size: 12px;
    }

    .pdf_table th p{
        font-weight: normal;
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
        border-radius:2px
    }

    .title h1{
        position: relative;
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
<img alt="Logo" src="{{ public_path('assets/media/logos/ff/logo.png') }}" style="width: 200px; margin-bottom: 20px">

<div class="title">
    <h1>{{ __('Visit details')}}</h1>
    <div class="divider"></div>
</div>

<div class="card-body">
    <!--begin::Scroll-->
    <table class="pdf_table">
        <tr>
            <th>
                <p>
                    {{ __('Branch') }}
                </p>
            </th>
            <td>
                {{$visit->clientBranch?->getLabel() ?? '-'}}
            </td>
        </tr>
        <tr>
            <th>
                <p>
                    {{__('Car')}}
                </p>
            </th>
            <td>
                {{$visit->car?->getLabel() ?? '-'}}
            </td>
        </tr>
        <tr>
            <th>
                <p>
                    {{__('Employee')}}
                </p>
            </th>
            <td>
                {{$visit->employee?->label() ?? '-'}}
            </td>
        </tr>
        <tr>
            <th>
                <p>
                    {{ __('Visit date') }}
                </p>
            </th>
            <td>
                {{Carbon::parse($visit->date)?->tz(config('app.timezone_display'))->format('d.m.Y') ?? '-' }}
            </td>
        </tr>
        @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']) || $visit->getManagerApproved())
            <tr>
                <th>
                    <p>
                        {{ __('Start of work') }}
                    </p>
                </th>
                <td>
                    {{$visit->getWorkStartDatetime()?->tz(config('app.timezone_display'))?->format('d.m.Y H:i') ?? '-'}}
                </td>
            </tr>
            <tr>
                <th>
                    <p>
                        {{ __('End of work') }}
                    </p>
                </th>
                <td>
                    {{$visit->getWorkEndDatetime()?->tz(config('app.timezone_display'))?->format('d.m.Y H:i') ?? '-'}}
                </td>
            </tr>
        @endif
        <tr>
            <th>
                <p>
                    {{__('Status')}}
                </p>
            </th>
            <td>
                {{$visit->getStatus() ?? '-'}}
            </td>
        </tr>
        <tr>
            <th>
                <p>
                    {{__('Staff working')}}
                </p>
            </th>
            <td>
                {{ $visit->getStaffQty() ?? '-'}}
            </td>
        </tr>
        <tr>
            <th>
                <p>
                    <label for="manager-approved-check-{{ $visit->getId() }}">
                        {{__('Manager approved')}}
                    </label>
                </p>
            </th>
            <td>
                <div class="form-check">
                    {{ $visit->getManagerApproved() === 1 ? 'Yes' : 'No' }}
                </div>
            </td>
        </tr>
        <tr>
            <th>
                <p>
                    <label for="client-approved-check-{{ $visit->getId() }}">
                        {{__('Client approved')}}
                    </label>
                </p>
            </th>
            <td>
                <div class="form-check">
                    {{ $visit->getClientApproved() === 1 ? 'Yes' : 'No' }}
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="card-body" style="margin-top: 40px">
    <div class="title">
        <h2>{{__('Out of order photos')}}</h2>
    </div>
    <table class="pdf_images_table">
        @foreach ($visitFiles as $index => $file)
            @if ($index % 2 == 0)
                <tr>
                    @endif
                    <td style="vertical-align: top; padding: 10px;">
                        <div>
                            <img src="{{ public_path($file->getUrl()) }}">
                        </div>
                        <div class="comments-section">
                            @if ($file->comments->isEmpty())
                                <ul>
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
