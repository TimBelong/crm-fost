<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\OrderStatuses;
use App\Enums\OrderTypes;
use App\Enums\OrderWorkStatuses;
use App\Models\VisitsSchedule;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Sentry;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Throwable;

class CreateOrdersForCleaningFreezersVisits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'visits:create-cleaning-freezers-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create orders for CLEANING_FREEZERS visits that don\'t have any orders';

    public function __construct(
        protected OrdersRepository $ordersRepository,
        protected VisitsScheduleRepository $visitsScheduleRepository
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @throws \Throwable
     */
    public function handle(): int
    {
        $visits = $this->visitsScheduleRepository->freezerCleaningVisitsWithoutOrders();
        $totalVisits = $visits->count();

        if ($totalVisits === 0) {
            $this->info('No CLEANING_FREEZERS visits found.');
            return CommandAlias::SUCCESS;
        }

        $created = 0;

        foreach ($visits as $visit) {
            $this->info('Creating order for visit ID: ' . $visit->getId() . ' - ' . $visit->getDate());

            $orderParams = [
                'company_id' => $visit->company->getId(),
                'client_branch_id' => $visit->getClientBranchId(),
                'type' => OrderTypes::CLEANING_FREEZERS,
                'order_number' => $this->generateOrderNumber($visit),
                'until_date' => $visit->getDate(),
                'status' => OrderStatuses::IN_PROGRESS,
                'work_status' => OrderWorkStatuses::IN_PROGRESS,
            ];

            DB::beginTransaction();
            
            try {
                $order = $this->ordersRepository->create($orderParams);
                $this->visitsScheduleRepository->addOrder($visit->getId(), $order->getId());

                DB::commit();
                $created++;
                
            } catch (Throwable $e) {
                Sentry::captureException($e);
                DB::rollBack();
                continue;
            }
        }

        $this->info("Total CLEANING_FREEZERS visits: $totalVisits");
        $this->info("Orders created: $created");
        
        $this->info($created > 0 ? "Successfully created $created orders!" : 'No orders needed to be created.');

        return CommandAlias::SUCCESS;
    }

    /**
     * Generate order number for the visit
     */
    private function generateOrderNumber(VisitsSchedule $visit): string
    {
        $date = date('Ymd', strtotime($visit->getDate()));
        $time = date('His');
        usleep(100); // Ensure unique order number by adding a slight delay
        return "$date$time";
    }
} 