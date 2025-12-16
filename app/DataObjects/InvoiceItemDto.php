<?php

declare(strict_types=1);

namespace App\DataObjects;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use App\Repositories\TransportationRepository;
use App\Models\Transportation;

class InvoiceItemDto implements Arrayable
{
    public ?int $id = null;
    public ?int $visit_date_id = null;
    public ?Carbon $date = null;
    public ?float $working_hours = null;
    public ?int $workers_qty = null;
    public ?float $total_work_amount = null;
    public ?int $transportation_id = null;
    public ?float $transportation_rate = null;
    public ?float $warehouse = null;
    public ?int $discount_availability = 0;
    public ?float $discount = 25;
    public ?Collection $wage_rates = null;

    /**
     * @return int|null
     */
    public function getVisitDateId(): ?int
    {
        return $this->visit_date_id;
    }

    /**
     * @param int|null $visit_date_id
     *
     * @return InvoiceItemDto
     */
    public function setVisitDateId(?int $visit_date_id): InvoiceItemDto
    {
        $this->visit_date_id = $visit_date_id;

        return $this;
    }

    /**
     * @return \Carbon\Carbon|null
     */
    public function getDate(): ?Carbon
    {
        return $this->date;
    }

    /**
     * @param \Carbon\Carbon|null $date
     *
     * @return InvoiceItemDto
     */
    public function setDate(?Carbon $date): InvoiceItemDto
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDateTz(): ?string
    {
        if (!empty($this->date)) {
            return Carbon::parse($this->date, config('app.timezone_display'))->format('d.m.Y');
        }

        return '';
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param int|null $id
     *
     * @return InvoiceItemDto
     */
    public function setId(?int $id): InvoiceItemDto
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return float|null
     */
    public function getWorkingHours(): ?float
    {
        return $this->working_hours;
    }

    /**
     * @param float|null $working_hours
     *
     * @return InvoiceItemDto
     */
    public function setWorkingHours(mixed $working_hours): InvoiceItemDto
    {
        $this->working_hours = $working_hours;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getTransportationId(): ?int
    {
        return $this->transportation_id;
    }

    /**
     * @param int|null $transportation_id
     *
     * @return InvoiceItemDto
     */
    public function setTransportationId(?int $transportation_id): InvoiceItemDto
    {
        $this->transportation_id = $transportation_id;

        return $this;
    }

    /**
     * @return float|null
     */
    public function getTransportationRate(): ?float
    {
        return $this->transportation_rate;
    }

    /**
     * @param float|null $transportation_rate
     *
     * @return InvoiceItemDto
     */
    public function setTransportationRate(?float $transportation_rate): InvoiceItemDto
    {
        $this->transportation_rate = $transportation_rate;

        return $this;
    }

    public function getTransportationLabel(): string
    {
        $transportationRepository = app(TransportationRepository::class);
        /** @var Transportation $transportation */
        $transportation = $transportationRepository->find($this->transportation_id);
        if (!$transportation) {
            return __('Select an option');
        }

        return $transportation->getName() . ' | ' . $transportation->getAmount();
    }

    /**
     * @return float|null
     */
    public function getWarehouse(): ?float
    {
        return $this->warehouse;
    }

    /**
     * @param float|null $warehouse
     *
     * @return InvoiceItemDto
     */
    public function setWarehouse(?float $warehouse): InvoiceItemDto
    {
        $this->warehouse = $warehouse;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getDiscountAvailability(): ?int
    {
        return $this->discount_availability;
    }

    /**
     * @param int|null $discount_availability
     *
     * @return InvoiceItemDto
     */
    public function setDiscountAvailability(?int $discount_availability): InvoiceItemDto
    {
        $this->discount_availability = $discount_availability;

        return $this;
    }

    /**
     * @return float|null
     */
    public function getDiscount(): ?float
    {
        return $this->discount;
    }

    /**
     * @param float|null $discount
     *
     * @return InvoiceItemDto
     */
    public function setDiscount(?float $discount): InvoiceItemDto
    {
        $this->discount = $discount;

        return $this;
    }

    public function getWorkersQty(): ?int
    {
        return $this->workers_qty;
    }

    public function setWorkersQty(?int $workers_qty): InvoiceItemDto
    {
        $this->workers_qty = $workers_qty;

        return $this;
    }

    public function getWageRates(): Collection
    {
        return $this->wage_rates ?? collect();
    }

    public function setWageRates(?array $wage_rates): self
    {
        $this->wage_rates = collect($wage_rates);

        return $this;
    }

    private function mapToWageRateDtos(Collection $wageRates): Collection
    {
        return $wageRates->map(fn($wageRate) => $wageRate instanceof WageRateDto
            ? $wageRate
            : new WageRateDto(
                id:     $wageRate['id'] ?? null,
                name:   $wageRate['name'] ?? null,
                amount: $wageRate['amount'] ?? null,
                hours:  $wageRate['hours'] ? (float)$wageRate['hours'] : null
            )
        );
    }

    public function getTotalPrice(): float
    {
        $transportationRate = (float)($this->getTransportationRate() ?? 0);
        
        $transportation = $this->getDiscountAvailability()
            ? $transportationRate - ($transportationRate * $this->getDiscount() / 100)
            : $transportationRate;

        $totalWorkAmount = (float)($this->getTotalWorkAmount() ?? 0);
        $warehouse = (float)($this->getWarehouse() ?? 0);

        return $totalWorkAmount + $transportation + $warehouse;
    }

    public function getTotalWorkAmount(): ?float
    {
        return $this->total_work_amount;
    }

    public function setTotalWorkAmount(?float $total_work_amount): InvoiceItemDto
    {
        $this->total_work_amount = $total_work_amount;

        return $this;
    }

    public function toArray(): mixed
    {
        return [
            'id' => $this->id,
            'visit_date_id' => $this->visit_date_id,
            'date' => $this->date,
            'working_hours' => $this->working_hours,
            'workers_qty' => $this->workers_qty,
            'total_work_amount' => $this->total_work_amount,
            'transportation_id' => $this->transportation_id,
            'transportation_rate' => $this->transportation_rate,
            'warehouse' => $this->warehouse,
            'discount_availability' => $this->discount_availability,
            'discount' => $this->discount,
            'wage_rates' => $this->wage_rates->toArray(),
        ];
    }
}