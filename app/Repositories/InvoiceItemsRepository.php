<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DataObjects\WageRateDto;
use App\Enums\OrderTypes;
use App\Enums\VisitTypes;
use App\Models\InvoiceItems;
use App\Models\VisitsSchedule;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;

class InvoiceItemsRepository extends AbstractRepository
{
    public function __construct(
        protected VisitsScheduleRepository $visitsScheduleRepository,
    ) {
    }

    public function find($id): Model|Collection|InvoiceItems|array|null
    {
        return InvoiceItems::find($id);
    }

    public function findMany(array $ids)
    {
        return InvoiceItems::whereIn('id', $ids)->get();
    }

    public function create($attributes): Model
    {
        return InvoiceItems::create($attributes);
    }

    public function calculateOrders(array|Collection $orders, InvoiceItems $invoiceItem): InvoiceItems
    {
        $totalWorkAmount = 0;

        foreach ($orders as $activeOrder) {
            if ($activeOrder->getType() === OrderTypes::WAREHOUSE) {
                $invoiceItem->setWarehouse($activeOrder->calculateWorkAmount());
            } else {
                // Calculate work amount for non-warehouse orders
                $workAmount = $activeOrder->calculateWorkAmount();
                $totalWorkAmount += $workAmount;
            }
        }

        // Set the total work amount in the invoice item
        $invoiceItem->setTotalWorkAmount($totalWorkAmount);
        $invoiceItem->save();

        return $invoiceItem;
    }

    public function createOrFirst(
        int $invoiceId,
        int $visitId,
        bool $first = false,
        ?float $transportationDiscount = null
    ): Model|InvoiceItems {
        /** @var VisitsSchedule $visit */
        $visit = $this->visitsScheduleRepository->find($visitId);

        /** @var InvoiceItems $invoiceItem */
        $invoiceItem = InvoiceItems::query()
            ->leftJoin('visits_schedule', 'invoice_items.visit_date_id', '=', 'visits_schedule.id')
            ->where('invoice_id', '=', $invoiceId)
            ->where('visits_schedule.date', '=', $visit->getDate())
            ->first();

        if ($invoiceItem instanceof InvoiceItems) {
            $this->calculateOrders($visit->activeOrders, $invoiceItem);
            $invoiceItem->setTransportationId($visit->clientBranch?->transportation?->getId());
            $invoiceItem->save();

            return $invoiceItem;
        }

        if ($first) {
            $invoiceItem = InvoiceItems::create(
                [
                    'invoice_id' => $invoiceId,
                    'visit_date_id' => $visitId,
                    'transportation_discount' => $visit->getType() === VisitTypes::CUMULATIVE ? $transportationDiscount
                        : null,
                    'workers_qty' => $this->visitsScheduleRepository->getWorkersQty($visit),
                    'transportation_id' => $visit->clientBranch?->transportation?->getId(),
                ]
            );

            return $this->calculateOrders($visit->activeOrders, $invoiceItem);
        }

        $invoiceItem = InvoiceItems::create(
            [
                'invoice_id' => $invoiceId,
                'visit_date_id' => $visitId,
                'workers_qty' => $this->visitsScheduleRepository->getWorkersQty($visit),
                'transportation_id' => $visit->clientBranch?->transportation?->getId(),
            ]
        );



        return $this->calculateOrders($visit->activeOrders, $invoiceItem);
    }

    public function update($id, array $attributes): bool|null
    {
        /** @var InvoiceItems $invoiceItem */
        $invoiceItem = InvoiceItems::find($id);

        return $invoiceItem->update($attributes);
    }

    public function getItemsByInvoiceId(int $invoiceId): Collection
    {
        return InvoiceItems::where('invoice_id', $invoiceId)->get();
    }

    public function deleteItems(array $ids): void
    {
        InvoiceItems::whereIn('id', $ids)->delete();
    }

    public function all(): Collection|array
    {
        return InvoiceItems::all();
    }

    public function delete($id): ?bool
    {
        return InvoiceItems::find($id)->delete();
    }

    public function updateWageRate(
        SupportCollection $wageRates,
        int $index,
        int $wageRateId,
        string $wageRateAmount
    ): SupportCollection {
        return $wageRates->map(function ($wageRate, $key) use ($index, $wageRateId, $wageRateAmount) {
            if ($key === $index) {
                if ($wageRate instanceof WageRateDto) {
                    return new WageRateDto(
                        id:     $wageRateId,
                        name:   $wageRate->getName(),
                        amount: (float)$wageRateAmount,
                    );
                }

                return new WageRateDto(
                    id:     $wageRateId,
                    name:   $wageRate['name'] ?? null,
                    amount: (float)$wageRateAmount,
                );
            }

            return $wageRate;
        });
    }

    /**
     * Check and update discount availability for invoice items collection
     */
    public function applyShiftDiscounts(SupportCollection $invoiceItems): SupportCollection
    {
        return $invoiceItems->map(function ($invoiceItem, $index) {
            if ($invoiceItem->getVisitDateId()) {
                if ($this->visitsScheduleRepository->hasVisitDiscount($invoiceItem->getVisitDateId())) {
                    $invoiceItem->setDiscountAvailability(1);
                }
            }

            return $invoiceItem;
        });
    }
}