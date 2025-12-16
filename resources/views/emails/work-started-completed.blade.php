@php use App\Models\Notifications;use Yiisoft\Json\Json;use App\Models\VisitsSchedule; use App\Models\User @endphp
@php
    /**
     * @var Notifications $notification
     * @var VisitsSchedule $visit;
     * @var User $user
     */
@endphp
<p>
    Dobrý den,
</p>
<p>
    <b>{{ __('Client') }}</b>: {{ $visit->clientBranch->getLabel()}}
</p>
<p>
    <b>{{ __('User') }}</b>: {{ $user->getName() }} | {{$user->getEmail()}}
</p>
<p>
    <b>{{ __('Start of work') }}</b>: {{ $notification->getContent() }}
</p>
<p>
    <b>{{ __('End of work') }}</b>: {{ $visit->getWorkEndDatetime() }}
</p>
