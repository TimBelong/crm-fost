<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\VisitTypes;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\InvoiceItemsRepository;
use App\Repositories\InvoicesRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateRegularInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-regular-invoices {--all}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * @param VisitsSchedule[] $visits
     *
     * @return void
     */
    protected function generateByVisits($visits, Carbon $date): void
    {
        /** @var InvoicesRepository $invoiceRepository */
        $invoiceRepository = app(InvoicesRepository::class);
        /** @var InvoiceItemsRepository $invoiceItemsRepository */
        $invoiceItemsRepository = app(InvoiceItemsRepository::class);

        $visitsByBranch = [];

        foreach ($visits as $visit) {
            if ($visit->activeOrdersWithParent()->count() <= 0) {
                $visit->delete();
                continue;
            }
            $visitsByBranch[$visit->clientBranch->getId()][] = $visit;
        }

        $ordersWithoutInvoices = collect();

        foreach ($visitsByBranch as $branchId => $branchVisits) {
            $ordersWithoutInvoices->put($branchId, collect());

            /** @var VisitsSchedule $visit */
            foreach ($branchVisits as $visit) {
                if ($visit->ordersWithoutInvoices->count() > 0) {
                    $visit->ordersWithoutInvoices->each(
                        function (Orders $order) use ($ordersWithoutInvoices, $branchId) {
                            $ordersWithoutInvoices->get($branchId)->push($order);
                        }
                    );
                }
            }
        }

        foreach ($ordersWithoutInvoices as $branchId => $orders) {
            if ($orders->count() === 0) {
                continue;
            }

            /** @var Orders $order */
            foreach ($orders as $order) {
                $invoice = $invoiceRepository->createWithRelations(
                    [
                        'client_branch_id' => $branchId,
                        'locked' => false,
                        'accounting_period_month' => $date->month,
                        'accounting_period_year' => $date->year,
                    ],
                    [
                        [
                            'id' => $order->getId(),
                            'text' => $order->getOrderNumber(),
                        ],
                    ],
                );

                /** @var VisitsSchedule $visit */
                $visit = $order->visits->first();
                $invoiceItemsRepository->createOrFirst($invoice->getId(), $visit->getId(), true);
            }
        }
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        /** @var VisitsScheduleRepository $visitRepository */
        $visitRepository = app(VisitsScheduleRepository::class);

        try {
            if ($this->option('all')) {
                $startDate = Carbon::parse('2025-01-01')->startOfDay();

                while ($startDate->isTomorrow() === false) {
                    $this->info("Processing regular invoices for date: {$startDate->toDateString()}");

                    try {
                        $visits = $visitRepository->getVisitsForDay(VisitTypes::REGULAR, $startDate);
                        if (count($visits) > 0) {
                            $this->generateByVisits($visits, $startDate);
                        }
                    } catch (Throwable $e) {
                        $this->error("Error on {$startDate->toDateString()}: " . $e->getMessage());
                    }

                    $startDate->addDay();
                }
            } else {
                $today = now();
                $this->info("Processing regular invoices for today: {$today->toDateString()}");

                $visits = $visitRepository->getVisitsForDay(VisitTypes::REGULAR);
                $this->generateByVisits($visits, $today);
            }
        } catch (Throwable $e) {
            Log::error('Error generating regular invoices: ' . $e->getMessage());
            $this->error('An error occurred while generating invoices: ' . $e->getMessage());
            return;
        }

        $this->info('Invoices generated successfully');
    }
}
