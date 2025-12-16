@php
    use App\Models\AuditLogs;
    use App\Models\Files;
    use App\Models\Tickets;
    use Illuminate\Database\Eloquent\Collection;

    /**
     * @var AuditLogs[]|Collection $logs
     * @var AuditLogs|null $auditLog
     */
@endphp

<div class="card shadow-sm">
    <div class="card-header bg-light py-3">
        <div class="d-flex align-items-end justify-content-between mb-5">
            <div class="d-flex align-items-center">
                <i class="fas fa-history text-primary me-2"></i>
                <h3 class="card-title mb-0">{{ __('Activity logs') }}</h3>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        @if($logs->isNotEmpty())
            @if($auditLog->getModelType() === Files::class)
                @include('livewire.audit-logs._partials.files')
            @elseif($auditLog->getModelType() === Tickets::class)
                @include('livewire.audit-logs._partials.tickets')
            @endif
        @else
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list text-muted mb-3" style="font-size: 3rem;"></i>
                <p class="text-muted">{{ __('No activity logs found.') }}</p>
            </div>
        @endif
    </div>
</div>