@php
    use App\Models\AuditLogs;
    use App\Enums\AuditLogEvents;
    use Illuminate\Database\Eloquent\Collection;

    /**
     * @var AuditLogs[]|Collection $logs
     */
@endphp

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
        <tr>
            <th class="text-center" style="width: 60px;">{{ __('ID') }}</th>
            <th style="width: 100px;">{{ __('File ID') }}</th>
            <th>{{ __('Message') }}</th>
            <th style="width: 120px;">{{ __('Action') }}</th>
            <th style="width: 160px;">{{ __('User') }}</th>
            <th style="width: 120px;">{{ __('IP Address') }}</th>
            <th style="width: 160px;">{{ __('Created At') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($logs as $log)
            <tr>
                <td class="text-center fw-bold text-muted">{{ $log->getId() }}</td>
                <td>
                    <span class="badge bg-light text-dark">{{ $log->getModelId() }}</span>
                </td>
                <td>
                    @if($log->getAction() === AuditLogEvents::EXTRACTED_FROM_PDF && isset($log->message[1]['data']))
                        <div class="pdf-data border rounded p-2 bg-light">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <tbody>
                                    @foreach($log->message[1]['data'] as $key => $value)
                                        <tr>
                                            <th class="text-muted" style="width: 40%;">{{ $key }}</th>
                                            <td class="fw-medium">{{ is_array($value) ? json_encode($value) : $value }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <p class="mb-0">{!! $log->formatted_message !!}</p>
                    @endif
                </td>
                <td>
                    <span class="badge">{{ AuditLogEvents::getLabel($log->getAction()) }}</span>
                </td>
                <td>
                    @if($log->user)
                        <div class="d-flex align-items-center">
                            <span class="text-truncate">{{ $log->user->getEmail() }}</span>
                        </div>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    <span class="text-monospace small">{{ $log->getIpAddress() }}</span>
                </td>
                <td>
                    <div class="d-flex align-items-center">
                        <i class="far fa-clock text-muted me-1"></i>
                        <span>{{ $log->created_at->tz(config('app.timezone_display'))->format('d.m.Y H:i:s') }}</span>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>