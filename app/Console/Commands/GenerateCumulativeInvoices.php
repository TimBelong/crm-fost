<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\VisitTypes;
use App\Models\Invoices;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\InvoiceItemsRepository;
use App\Repositories\InvoicesRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateCumulativeInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-cumulative-invoices {--all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates cumulative invoices for visits';

    protected function processVisit(VisitsSchedule $visit): void
    {
        Log::info("Generating cumulative invoices for visit ID: {$visit->getId()}");

        /** @var InvoicesRepository $invoiceRepository */
        $invoiceRepository = app(InvoicesRepository::class);

        /** @var InvoiceItemsRepository $invoiceItemsRepository */
        $invoiceItemsRepository = app(InvoiceItemsRepository::class);

        if ($visit->ordersWithoutInvoices->count() > 0) {
            $invoice = $invoiceRepository->createWithRelations(
                [
                    'client_branch_id' => $visit->clientBranch->getId(),
                    'locked' => false,
                    'accounting_period_month' => Carbon::parse($visit->getDate())->month,
                    'accounting_period_year' => Carbon::parse($visit->getDate())->year
                ],
                $visit->ordersWithoutInvoices->map(fn(Orders $order) => ['id' => $order->getId()])->toArray(),
            );

            $invoiceItemsRepository->createOrFirst($invoice->getId(), $visit->getId(), true);
        }

        if ($visit->ordersWithInvoices->count() > 0) {
            foreach ($visit->ordersWithInvoices as $order) {
                /** @var Invoices $orderInvoice */
                $orderInvoice = $order->invoices->first();
                $invoiceItemsRepository->createOrFirst($orderInvoice->getId(), $visit->getId());
            }
        }
    }

    /**
     * @param VisitsSchedule[] $visits
     *
     * @return void
     */
    protected function generateByVisits($visits): void
    {
        $visitsByBranch = [];

        foreach ($visits as $visit) {
            if ($visit->activeOrdersWithParent()->count() <= 0) {
                $visit->delete();
                continue;
            }
            $visitsByBranch[$visit->clientBranch->getId()][] = $visit;
        }

        foreach ($visitsByBranch as $branchVisits) {
            /** @var VisitsSchedule $firstVisit */
            $firstVisit = $branchVisits[0];

            foreach ($branchVisits as $visit) {
                if ($visit->getId() !== $firstVisit->getId()) {
                    if ($visit->activeOrdersWithParent()->count() > 0) {
                        $firstVisit->orders()->attach($visit->activeOrdersWithParent()->pluck('id')->toArray());
                        $visit->orders()->detach();
                    }
                    $visit->delete();
                }
            }

            $this->processVisit($firstVisit);
        }
    }

    public function handle(): void
    {
        /** @var VisitsScheduleRepository $visitRepository */
        $visitRepository = app(VisitsScheduleRepository::class);

        try {
            if ($this->option('all')) {
                $startDate = Carbon::parse('2025-01-01')->startOfDay();

                while ($startDate->isToday() === false) {
                    $this->info("Processing cumulative invoices for date: {$startDate->toDateString()}");

                    try {
                        $visits = $visitRepository->getVisitsForDay(VisitTypes::CUMULATIVE, $startDate);
                        if (count($visits) > 0) {
                            $this->generateByVisits($visits);
                        }
                    } catch (Throwable $e) {
                        $this->error("Error on {$startDate->toDateString()}: " . $e->getMessage());
                    }

                    $startDate->addDay();
                }
            } else {
                $today = now();
                $this->info("Processing cumulative invoices for today: {$today->toDateString()}");

                $visits = $visitRepository->getVisitsForDay(VisitTypes::CUMULATIVE);
                $this->generateByVisits($visits);
            }
        } catch (Throwable $e) {
            Log::error('Error generating cumulative invoices: ' . $e->getMessage());
            $this->error('An error occurred while generating invoices: ' . $e->getMessage());
            return;
        }

        $this->info('Invoices generated successfully');
    }
}