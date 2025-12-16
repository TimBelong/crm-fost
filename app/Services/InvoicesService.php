<?php

declare(strict_types=1);

namespace App\Services;

use App\DataObjects\InvoiceItemDto;
use App\DataObjects\WageRateDto;
use App\Enums\OrderTypes;
use App\Enums\VisitTypes;
use App\Models\InvoiceItems;
use App\Models\Invoices;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\InvoiceItemsRepository;
use App\Repositories\InvoicesRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InvoicesService
{
    public function __construct(
        private readonly InvoicesRepository $invoicesRepository,
        private readonly InvoiceItemsRepository $invoiceItemsRepository,
        private readonly VisitsScheduleRepository $visitsScheduleRepository,
        private readonly WageCalculator $wageCalculator
    ) {
    }

    public function mapInvoiceItems(\Illuminate\Database\Eloquent\Collection $items): Collection
    {
        return $items->map(function (InvoiceItems $item) {
            $workersQty = 0;

            $invoiceItem = new InvoiceItemDto();
            $invoiceItem->setId($item->getId());
            $invoiceItem->setVisitDateId($item->getVisitDateId());
            $invoiceItem->setDate(Carbon::parse($item->visitDate->getDate()));
            if ($item->getVisitDateId()) {
                $workersQty = $this->visitsScheduleRepository->getWorkersQtyByVisitId($item->getVisitDateId());
            }
            $invoiceItem->setWorkersQty($workersQty);
            
            $invoiceItem->setTotalWorkAmount($item->getTotalWorkAmount());
            
            $invoiceItem->setTransportationId($item->getTransportationId());
            $invoiceItem->setTransportationRate($item->transportation?->getAmount());
            $invoiceItem->setWarehouse($item->getWarehouse());
            $invoiceItem->setDiscountAvailability($item->getTransportationDiscount() ? 1 : 0);
            $invoiceItem->setDiscount($item->getTransportationDiscount());

            $wageRates = $item->wageRates->map(function ($wageRate) {
                return new WageRateDto(
                    id:     $wageRate->getId(),
                    name:   $wageRate->getName(),
                    amount: $wageRate->getAmount(),
                    hours:  $wageRate->pivot->working_hours,
                );
            })->toArray();

            $invoiceItem->setWageRates($wageRates);

            return $invoiceItem;
        });
    }

    public function createInvoice(
        array $params,
        array $ordersId,
        array|Collection|null $materials = [],
        array|Collection|null $attachments = [],
        array|Collection|null $invoiceItems = [],
    ): Invoices {
        $invoice = $this->invoicesRepository->createWithRelations(
            $params,
            $ordersId,
            $materials,
            $attachments,
        );

        $this->processInvoiceItems($invoice, $invoiceItems);

        return $invoice;
    }

    public function updateInvoice(
        int $invoiceId,
        array $params,
        ?array $ordersId = [],
        array|Collection|null $materials = [],
        array|Collection|null $attachments = [],
        array|Collection|null $invoiceItems = [],
    ): void {
        $invoice = $this->invoicesRepository->updateWithRelations(
            $invoiceId,
            $params,
            $ordersId,
            $materials,
            $attachments
        );

        $this->processInvoiceItems($invoice, $invoiceItems, true);
    }

    public function saveInvoiceItem(Invoices $invoice, InvoiceItemDto $item): InvoiceItems
    {
        $params = [
            'invoice_id' => $invoice->getId(),
            'visit_date_id' => $item->getVisitDateId(),
            'workers_qty' => $item->getWorkersQty() ?? 1,
            'warehouse' => $item->getWarehouse() ?? 0,
            'transportation_id' => $item->getTransportationId(),
            'discount_availability' => $item->getDiscountAvailability() ?? 0,
            'transportation_discount' => $item->getDiscountAvailability() == 1 ? $item->getDiscount() : null,
            'total_work_amount' => $item->getTotalWorkAmount(),
        ];

        try {
            if ($item->getId()) {
                $this->invoiceItemsRepository->update($item->getId(), $params);
                $invoiceItem = $this->invoiceItemsRepository->find($item->getId());
            } else {
                $invoiceItem = $this->invoiceItemsRepository->create($params);
            }

            if ($invoiceItem && $item->getWageRates()->isNotEmpty()) {
                $this->syncWageRates($invoiceItem, $item->getWageRates());
            }

            return $invoiceItem;
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    private function processInvoiceItems(
        Invoices $invoice,
        array|Collection|null $invoiceItems = [],
        bool $isUpdate = false
    ): void {
        if (empty($invoiceItems)) {
            return;
        }

        $invoiceItems = collect($invoiceItems);

        if ($isUpdate) {
            $existingItemIds = $this->invoiceItemsRepository
                ->getItemsByInvoiceId($invoice->getId())
                ->pluck('id');

            $incomingItemIds = $invoiceItems->pluck('id')->filter();
            $idsToDelete = $existingItemIds->diff($incomingItemIds)->toArray();

            if (!empty($idsToDelete)) {
                $this->invoiceItemsRepository->findMany($idsToDelete)
                    ->each(function ($item) {
                        $item->wageRates()->detach();
                    });
                $this->invoiceItemsRepository->deleteItems($idsToDelete);
            }
        }

        $invoiceItems->each(function (InvoiceItemDto $item) use ($invoice, $isUpdate) {
            $params = [
                'invoice_id' => $invoice->getId(),
                'visit_date_id' => $item->getVisitDateId(),
                'workers_qty' => $item->getWorkersQty() ?? null,
                'warehouse' => $item->getWarehouse() ?? 0,
                'transportation_id' => $item->getTransportationId(),
                'discount_availability' => $item->getDiscountAvailability() ?? 0,
                'transportation_discount' => $item->getDiscountAvailability() == 1 ? $item->getDiscount() : null,
                'total_work_amount' => $item->getTotalWorkAmount(),
            ];

            $invoiceItem = null;
            if ($isUpdate && $item->getId()) {
                $this->invoiceItemsRepository->update($item->getId(), $params);
                $invoiceItem = $this->invoiceItemsRepository->find($item->getId());
            } else {
                $invoiceItem = $this->invoiceItemsRepository->create($params);
            }

            if ($invoiceItem && $item->getWageRates()->isNotEmpty()) {
                $this->syncWageRates($invoiceItem, $item->getWageRates());
            }
        });
    }

    private function syncWageRates(InvoiceItems $invoiceItem, $wageRates): void
    {
        $syncData = collect($wageRates)->mapWithKeys(function ($wageRate) {
            return [
                $wageRate['id'] => [
                    'working_hours' => $wageRate['hours'] ?? 0,
                ],
            ];
        })->toArray();

        $invoiceItem->wageRates()->sync($syncData);
    }

    /**
     * Generate invoices from shifts
     */
    public function generateInvoicesFromShifts($shifts, Carbon $targetDate): void
    {
        $visitsByType = $this->getVisitsFromShifts($shifts);

        // Generate regular invoices
        if ($visitsByType['regular']->isNotEmpty()) {
            $this->generateRegularInvoices($visitsByType['regular'], $targetDate);
        }

        // Generate cumulative invoices
        if ($visitsByType['cumulative']->isNotEmpty()) {
            $this->generateCumulativeInvoices($visitsByType['cumulative']);
        }
    }

    /**
     * Extract visits from shifts and group by type
     */
    private function getVisitsFromShifts($shifts): array
    {
        $regularVisits = collect();
        $cumulativeVisits = collect();

        foreach ($shifts as $shift) {
            $shiftVisits = $shift->visits()->with(
                [
                    'clientBranch',
                    'activeOrders',
                    'ordersWithoutInvoices',
                    'ordersWithInvoices',
                ]
            )->get();

            foreach ($shiftVisits as $visit) {
                if ($visit->getType() === VisitTypes::REGULAR) {
                    $regularVisits->push($visit);
                } elseif ($visit->getType() === VisitTypes::CUMULATIVE) {
                    $cumulativeVisits->push($visit);
                }
            }
        }

        return [
            'regular' => $regularVisits,
            'cumulative' => $cumulativeVisits,
        ];
    }

    private function generateRegularInvoices($visits, Carbon $date): void
    {
        $visitsByBranch = [];

        foreach ($visits as $visit) {
            if ($visit->activeOrdersWithParent()->count() <= 0) {
                $visit->delete();
                continue;
            }
            
            // Calculate and update order fields before creating invoices
            $this->calculateAndUpdateOrderFields($visit);
            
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
                $invoice = $this->invoicesRepository->createWithRelations(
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
                $this->invoiceItemsRepository->createOrFirst($invoice->getId(), $visit->getId(), true);
            }
        }
    }

    /**
     * @param VisitsSchedule[] $visits
     *
     * @return void
     */
    private function generateCumulativeInvoices(array|Collection $visits): void
    {
        $visitsByBranch = [];

        foreach ($visits as $visit) {
            if ($visit->activeOrdersWithParent()->count() <= 0 && $visit->getType() !== VisitTypes::CUMULATIVE) {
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

            $this->processCumulativeVisit($firstVisit);
        }
    }

    private function processCumulativeVisit(VisitsSchedule $visit): void
    {
        $transportationDiscount = $visit->firstShift()?->getHasDiscount() ? 25 : null;

        // Calculate and update order fields before creating invoice
        $this->calculateAndUpdateOrderFields($visit);

        if ($visit->ordersWithoutInvoices->count() > 0) {
            $invoice = $this->invoicesRepository->createWithRelations(
                [
                    'client_branch_id' => $visit->clientBranch->getId(),
                    'locked' => false,
                    'accounting_period_month' => Carbon::parse($visit->getDate())->month,
                    'accounting_period_year' => Carbon::parse($visit->getDate())->year,
                ],
                $visit->ordersWithoutInvoices->map(fn(Orders $order) => ['id' => $order->getId()])->toArray(),
            );

            $this->invoiceItemsRepository->createOrFirst(
                $invoice->getId(),
                $visit->getId(),
                true,
                $transportationDiscount
            );
        }

        if ($visit->ordersWithInvoices->count() > 0) {
            foreach ($visit->ordersWithInvoices as $order) {
                /** @var Invoices $orderInvoice */
                $orderInvoice = $order->invoices->first();
                $this->invoiceItemsRepository->createOrFirst(
                    $orderInvoice->getId(),
                    $visit->getId(),
                    false,
                    $transportationDiscount
                );
            }
        }
    }
    
    /**
     * Calculate and update all order fields using the same logic as BulkShiftSeeder
     */
    private function calculateAndUpdateOrderFields(VisitsSchedule $visit): void
    {
        $orders = $visit->activeOrdersWithParent();
        
        if ($orders->isEmpty()) {
            return;
        }
        
        // Process each order
        foreach ($orders as $order) {
            // If order is warehouse type, calculate warehouse cost
            if ($order->type === OrderTypes::WAREHOUSE) {
                $this->calculateWarehouseOrder($order, $visit);
            } else {
                // Regular order - calculate all fields
                $this->updateOrderCalculations($order, $visit);
            }
        }
    }
    
    /**
     * Update order with calculated fields
     */
    private function updateOrderCalculations(Orders $order, VisitsSchedule $visit): void
    {
        // Skip if work times are not set
        if (!$order->work_start_time || !$order->work_end_time) {
            return;
        }
        
        // Calculate working hours from time difference
        $workStart = Carbon::parse($order->work_start_time);
        $workEnd = Carbon::parse($order->work_end_time);
        $workingHours = $workStart->diffInHours($workEnd);
        
        // Get workers quantity (use existing value or default to 1)
        $workersQuantity = $order->workers_quantity ?? 1;
        
        // Calculate prices using WageCalculator
        $wageResult = $this->wageCalculator->calculate($workStart, $workEnd, false);
        $pricePerHour = $workingHours > 0 ? round($wageResult['total_wage'] / $workingHours, 2) : 0;
        $priceTotal = round($wageResult['total_wage'], 2);
        
        // Calculate material cost if not set
        $materialTotal = $order->material;
        if (!$materialTotal) {
            $materialTotal = $this->calculateMaterialCost($order);
        }
        
        // Get transportation amounts
        $delivery = null;
        $delivery25 = null;
        if ($visit->clientBranch && $visit->clientBranch->transportation) {
            $transportationAmount = $visit->clientBranch->transportation->getAmount();
            $delivery = $transportationAmount;
            $delivery25 = round($transportationAmount * 0.75, 2);
        }
        
        // Calculate total
        $orderTotal = $priceTotal + ($materialTotal ?? 0) + ($delivery ?? 0) + ($order->warehouse ?? 0);
        
        // Update order
        $order->update([
            'working_hours' => $workingHours,
            'workers_quantity' => $workersQuantity,
            'price_per_hour' => $pricePerHour,
            'price_total' => $priceTotal,
            'material' => $materialTotal,
            'delivery' => $delivery,
            'delivery_25' => $delivery25,
            'total' => round($orderTotal, 2),
            'realization' => $visit->date,
        ]);
    }
    
    /**
     * Calculate material cost from order materials
     */
    private function calculateMaterialCost(Orders $order): ?float
    {
        $materials = $order->materials()->get();
        
        if ($materials->isEmpty()) {
            return null;
        }
        
        $totalMaterialCost = 0.0;
        
        foreach ($materials as $material) {
            $qty = $material->pivot->qty ?? 1;
            $unitPrice = !empty($material->package_price) 
                ? (float)$material->package_price 
                : (!empty($material->package_absolut_price) ? (float)$material->package_absolut_price : 100);
            
            $totalMaterialCost += $qty * $unitPrice;
        }
        
        return round($totalMaterialCost, 2);
    }
    
    /**
     * Calculate warehouse order costs
     */
    private function calculateWarehouseOrder(Orders $order, VisitsSchedule $visit): void
    {
        // If warehouse cost is already set, skip calculation
        if ($order->warehouse) {
            return;
        }
        
        // Only calculate if work times exist
        if (!$order->work_start_time || !$order->work_end_time) {
            // Skip if no work times are set
            return;
        }
        
        // Calculate warehouse cost from work times
        $workStart = Carbon::parse($order->work_start_time);
        $workEnd = Carbon::parse($order->work_end_time);
        
        $wageResult = $this->wageCalculator->calculate($workStart, $workEnd, false);
        $warehouseCost = round($wageResult['total_wage'], 2);
        
        // Calculate material cost if not set
        $materialTotal = $order->material;
        if (!$materialTotal) {
            $materialTotal = $this->calculateMaterialCost($order);
        }
        
        // Get transportation amounts
        $delivery = null;
        $delivery25 = null;
        if ($visit->clientBranch && $visit->clientBranch->transportation) {
            $transportationAmount = $visit->clientBranch->transportation->getAmount();
            $delivery = $transportationAmount;
            $delivery25 = round($transportationAmount * 0.75, 2);
        }
        
        // Calculate total: Price Total + Warehouse + Material + Delivery
        $priceTotal = (float)($order->price_total ?? 0);
        $newTotal = $priceTotal + $warehouseCost + ($materialTotal ?? 0) + ($delivery ?? 0);
        
        // Update the warehouse order
        $order->update([
            'warehouse' => $warehouseCost,
            'material' => $materialTotal,
            'delivery' => $delivery,
            'delivery_25' => $delivery25,
            'total' => round($newTotal, 2),
            'realization' => $visit->date,
        ]);
    }
}