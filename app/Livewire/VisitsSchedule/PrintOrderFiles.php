<?php

declare(strict_types=1);

namespace App\Livewire\VisitsSchedule;

use App\Jobs\MergeVisitPdf;
use App\Models\VisitsSchedule;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Component;

class PrintOrderFiles extends Component
{
    public ?VisitsSchedule $visit = null;
    public ?string $jobCacheKey = null;

    public function mount(VisitsSchedule $visit)
    {
        $this->visit = $visit;
    }

    public function printFiles()
    {
        $this->jobCacheKey = 'merge_pdf_' . $this->visit->getId() . '_' . Str::random(8);
        MergeVisitPdf::dispatch($this->visit->getId(), $this->jobCacheKey);
        Cache::put($this->jobCacheKey, ['status' => 'queued'], now()->addMinutes(10));
    }

    public function checkJobStatus()
    {
        if (!$this->jobCacheKey) {
            return;
        }

        $jobStatus = Cache::get($this->jobCacheKey);

        if (!$jobStatus) {
            return;
        }

        $statusHandlers = [
            'completed' => fn() => $this->handleCompleted($jobStatus),
            'failed' => fn() => $this->handleFailed($jobStatus),
        ];

        $handler = $statusHandlers[$jobStatus['status']] ?? null;

        if ($handler) {
            $handler();
        }
    }

    private function handleCompleted(array $jobStatus): void
    {
        Cache::forget($this->jobCacheKey);
        $this->dispatch('print-pdf', url: $jobStatus['url']);
        $this->jobCacheKey = null;
    }

    private function handleFailed(array $jobStatus): void
    {
        Cache::forget($this->jobCacheKey);
        $errorMessage = $jobStatus['error'] ?? 'Failed to process PDF files';
        session()->flash('error', $errorMessage);
        $this->jobCacheKey = null;
    }

    public function render()
    {
        if ($this->jobCacheKey) {
            $this->checkJobStatus();
        }

        return view('livewire.visits-schedule.print-order-files');
    }
}