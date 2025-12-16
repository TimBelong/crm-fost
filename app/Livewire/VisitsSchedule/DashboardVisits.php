<?php

namespace App\Livewire\VisitsSchedule;

use App\Models\VisitsSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use App\Enums\VisitTypes;

class DashboardVisits extends Component
{
    #[Url]
    public string $date_string = '';
    #[Url]
    public ?string $visit_type = VisitTypes::ALL;
    #[Url]
    public ?int $has_invoice = null;
    #[Url]
    public ?int $invoice_printed = null;
    public ?Collection $visits = null;
    public ?Carbon $today = null;
    public VisitsSchedule $visitsSchedule;


    public function mount(?string $date = null)
    {
        if (!empty($this->date_string)) {
            $this->today = Carbon::parse($this->date_string);
        } else {
            $this->today = $date ? Carbon::parse($date) : Carbon::now();
        }

        $this->loadVisits();
    }

    #[On('date-changed')]
    public function refresh($date)
    {
        $this->today = Carbon::parse($date);
        $this->loadVisits();
    }

    #[On('visit.search.change.visit-type')]
    public function changeVisitType(?string $visitType)
    {
        $this->visit_type = $visitType;
        $this->dispatch('visit.search', $this->all());
    }

    #[On('visit.search.change.invoices')]
    public function changeInvoices(?int $invoice)
    {
        $this->has_invoice = $invoice;
        $this->dispatch('visit.search', $this->all());
    }

    #[On('visit.search.change.invoice-printed')]
    public function changeInvoicesPrinted(?int $invoice)
    {
        $this->invoice_printed = $invoice;
        $this->dispatch('visit.search', $this->all());
    }

    public function loadVisits()
    {
        $startDate = $this->today->tz('Europe/Prague')->startOfDay();
        $endDate = $this->today->tz('Europe/Prague')->endOfDay();
        //TODO should be in visits repository
        $query = VisitsSchedule::with(['clientBranch'])
            ->whereHas('company', function ($query) {
                $query->where('company_id', Auth::user()->activeCompany->getId());
            })
            ->whereNotIn('type', [VisitTypes::MOVED])
            ->where('date', '>=', $startDate->format('Y-m-d'))
            ->where('date', '<=', $endDate->format('Y-m-d'));

        if (Auth::user()->hasRole('client')) {
            $query->whereHas('clientBranch', function ($query) {
                $query->where('client_id', Auth::user()->getClientId());
            });
        }

        if ($this->visit_type && $this->visit_type !== VisitTypes::ALL) {
            $query->where('type', $this->visit_type);
        }

        if ($this->has_invoice !== null) {
            if ($this->has_invoice === 1) {
                $query->whereHas('orders.invoices');
            } elseif ($this->has_invoice === 0) {
                $query->where(function ($query) {
                    $query->whereDoesntHave('orders')
                        ->orWhereHas('orders', function ($q) {
                            $q->whereDoesntHave('invoices');
                        });
                });
            }
        }

        if ($this->invoice_printed !== null) {
            if ($this->invoice_printed === 1) {
                $query->whereDoesntHave('orders', function ($q) {
                    $q->whereHas('invoices', function ($subQuery) {
                        $subQuery->where('printed', false);
                    });
                })->whereHas('orders');
            } else {
                $query->whereHas('orders', function ($q) {
                    $q->whereHas('invoices', function ($subQuery) {
                        $subQuery->where('printed', false);
                    });
                })->whereHas('orders');
            }
        }

        $this->visits = $query->get();
    }

    public function search()
    {
        $this->loadVisits();
    }

    public function resetForm()
    {
        $this->visit_type = VisitTypes::ALL;
        $this->invoice_printed = null;
        $this->has_invoice = null;
        $this->loadVisits();
    }

    public function previousDay()
    {
        $this->today = Carbon::parse($this->today)->subDay();
        $this->date_string = $this->today->format('Y-m-d');
        $this->dispatch('date-changed', $this->date_string);
    }

    public function nextDay()
    {
        $this->today = Carbon::parse($this->today)->addDay();
        $this->date_string = $this->today->format('Y-m-d');
        $this->dispatch('date-changed', $this->date_string);
    }

    public function render()
    {
        return view('pages/dashboards.livewire.dashboard-visits');
    }
}