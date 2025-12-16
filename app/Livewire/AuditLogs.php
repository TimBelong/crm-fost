<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\AuditLogs as AuditLogsModel;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class AuditLogs extends Component
{
    public ?AuditLogsModel $auditLog = null;
    public array|Collection|\Illuminate\Support\Collection $logs = [];

    public function mount(): void
    {
        $this->logs = is_array($this->logs) ? collect($this->logs) : $this->logs;
        $this->auditLog = $this->logs->first();
    }

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('livewire.audit-logs.logs');
    }
}