<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int                      $id
 * @property int                      $invoice_id
 * @property int                      $visit_date_id
 * @property int|null                 $workers_qty
 * @property float|null               $working_hours
 * @property int|null                 $wage_rate_id
 * @property float|null               $warehouse
 * @property float|null               $total_work_amount
 * @property int|null                 $transportation_id
 * @property float|null               $transportation_discount
 * @property string|null              $work_description
 * @property string|null              $note
 * @property Carbon|null              $created_at
 * @property Carbon|null              $updated_at
 * @property-read Invoices            $invoice
 * @property-read WageRates           $wageRates
 * @property-read VisitsSchedule|null $visitDate
 * @property-read Transportation|null $transportation
 */
class InvoiceItems extends Model
{
    use HasFactory;

    protected $table = 'invoice_items';
    protected $fillable
        = [
            'invoice_id',
            'visit_date_id',
            'workers_qty',
            'wage_rate_id',
            'warehouse',
            'total_work_amount',
            'transportation_id',
            'transportation_discount',
            'work_description',
            'note',
            'created_at',
            'updated_at',
        ];

    protected $casts = [
        'total_work_amount' => 'float',
        'warehouse' => 'float',
        'transportation_discount' => 'float',
        'working_hours' => 'float',
        'workers_qty' => 'integer',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoices::class, 'invoice_id', 'id');
    }

    public function wageRates(): BelongsToMany
    {
        return $this->belongsToMany(
            WageRates::class,
            'invoice_item_wage_rates',
            'invoice_item_id',
            'wage_rate_id'
        )->withPivot('working_hours');
    }

    public function transportation(): BelongsTo
    {
        return $this->belongsTo(Transportation::class, 'transportation_id', 'id');
    }

    public function visitDate(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class, 'visit_date_id', 'id');
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     *
     * @return InvoiceItems
     */
    public function setId(int $id): InvoiceItems
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getInvoiceId(): int
    {
        return $this->invoice_id;
    }

    /**
     * @param int $invoice_id
     *
     * @return InvoiceItems
     */
    public function setInvoiceId(int $invoice_id): InvoiceItems
    {
        $this->invoice_id = $invoice_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getVisitDateId(): int
    {
        return $this->visit_date_id;
    }

    /**
     * @param int $visit_date_id
     *
     * @return InvoiceItems
     */
    public function setVisitDateId(int $visit_date_id): InvoiceItems
    {
        $this->visit_date_id = $visit_date_id;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getWorkersQty(): ?int
    {
        return $this->workers_qty;
    }

    /**
     * @param int|null $workers_qty
     *
     * @return InvoiceItems
     */
    public function setWorkersQty(?int $workers_qty): InvoiceItems
    {
        $this->workers_qty = $workers_qty;

        return $this;
    }


    /**
     * @return int|null
     */
    public function getWageRateId(): ?int
    {
        return $this->wage_rate_id;
    }

    /**
     * @param int|null $wage_rate_id
     *
     * @return InvoiceItems
     */
    public function setWageRateId(?int $wage_rate_id): InvoiceItems
    {
        $this->wage_rate_id = $wage_rate_id;

        return $this;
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
     * @return InvoiceItems
     */
    public function setWarehouse(?float $warehouse): InvoiceItems
    {
        $this->warehouse = $warehouse;

        return $this;
    }

    /**
     * @return float|null
     */
    public function getTotalWorkAmount(): ?float
    {
        // Use getAttribute to ensure we get the value even if it's not loaded
        $value = $this->getAttribute('total_work_amount');
        return $value !== null ? (float)$value : null;
    }

    /**
     * @param float|null $total_work_amount
     *
     * @return InvoiceItems
     */
    public function setTotalWorkAmount(?float $total_work_amount): InvoiceItems
    {
        $this->total_work_amount = $total_work_amount;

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
     * @return InvoiceItems
     */
    public function setTransportationId(?int $transportation_id): InvoiceItems
    {
        $this->transportation_id = $transportation_id;

        return $this;
    }

    /**
     * @return float|null
     */
    public function getTransportationDiscount(): ?float
    {
        return $this->transportation_discount;
    }

    /**
     * @param float|null $transportation_discount
     *
     * @return InvoiceItems
     */
    public function setTransportationDiscount(?float $transportation_discount): InvoiceItems
    {
        $this->transportation_discount = $transportation_discount;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getWorkDescription(): ?string
    {
        return $this->work_description;
    }

    /**
     * @param string|null $work_description
     *
     * @return InvoiceItems
     */
    public function setWorkDescription(?string $work_description): InvoiceItems
    {
        $this->work_description = $work_description;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getNote(): ?string
    {
        return $this->note;
    }

    /**
     * @param string|null $note
     *
     * @return InvoiceItems
     */
    public function setNote(?string $note): InvoiceItems
    {
        $this->note = $note;

        return $this;
    }

    /**
     * @return \App\Models\Invoices
     */
    public function getInvoice(): Invoices
    {
        return $this->invoice;
    }

    /**
     * @param \App\Models\Invoices $invoice
     *
     * @return InvoiceItems
     */
    public function setInvoice(Invoices $invoice): InvoiceItems
    {
        $this->invoice = $invoice;

        return $this;
    }

    /**
     * @return \App\Models\WageRates
     */
    public function getWageRate(): WageRates
    {
        return $this->wageRate;
    }

    /**
     * @param \App\Models\WageRates $wageRate
     *
     * @return InvoiceItems
     */
    public function setWageRate(WageRates $wageRate): InvoiceItems
    {
        $this->wageRate = $wageRate;

        return $this;
    }

    /**
     * @return \App\Models\VisitsSchedule|null
     */
    public function getVisitDate(): ?VisitsSchedule
    {
        return $this->visitDate;
    }

    /**
     * @param \App\Models\VisitsSchedule|null $visitDate
     *
     * @return InvoiceItems
     */
    public function setVisitDate(?VisitsSchedule $visitDate): InvoiceItems
    {
        $this->visitDate = $visitDate;

        return $this;
    }

    /**
     * @return \App\Models\Transportation|null
     */
    public function getTransportation(): ?Transportation
    {
        return $this->transportation;
    }

    /**
     * @param \App\Models\Transportation|null $transportation
     *
     * @return InvoiceItems
     */
    public function setTransportation(?Transportation $transportation): InvoiceItems
    {
        $this->transportation = $transportation;

        return $this;
    }
}