<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int          $id
 * @property int          $invoice_item_id
 * @property int          $wage_rate_id
 * @property float        $working_hours
 *
 * @property InvoiceItems $invoiceItem
 * @property WageRates    $wageRate
 */
class InvoiceItemsWageRates extends Model
{
    use HasFactory;

    protected $table = 'invoice_item_wage_rates';
    protected $fillable = ['invoice_item_id', 'wage_rate_id', 'working_hours'];
    public $timestamps = false;

    public function invoiceItem(): BelongsTo
    {
        return $this->belongsTo(InvoiceItems::class, 'invoice_item_id');
    }

    public function wageRate(): BelongsTo
    {
        return $this->belongsTo(WageRates::class, 'wage_rate_id');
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
     * @return InvoiceItemsWageRates
     */
    public function setId(int $id): InvoiceItemsWageRates
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getInvoiceItemId(): int
    {
        return $this->invoice_item_id;
    }

    /**
     * @param int $invoice_item_id
     *
     * @return InvoiceItemsWageRates
     */
    public function setInvoiceItemId(int $invoice_item_id): InvoiceItemsWageRates
    {
        $this->invoice_item_id = $invoice_item_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getWageRateId(): int
    {
        return $this->wage_rate_id;
    }

    /**
     * @param int $wage_rate_id
     *
     * @return InvoiceItemsWageRates
     */
    public function setWageRateId(int $wage_rate_id): InvoiceItemsWageRates
    {
        $this->wage_rate_id = $wage_rate_id;

        return $this;
    }

    /**
     * @return float
     */
    public function getWorkingHours(): float
    {
        return $this->working_hours;
    }

    /**
     * @param float $working_hours
     *
     * @return InvoiceItemsWageRates
     */
    public function setWorkingHours(float $working_hours): InvoiceItemsWageRates
    {
        $this->working_hours = $working_hours;

        return $this;
    }
}
