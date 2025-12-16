<?php

namespace App\Models;

use App\Observers\TicketHasAssigneesObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $invoice_id
 * @property int $order_id
 *
 * @property Invoices $invoice
 * @property Orders $order
 */

class InvoiceOrders extends Model
{
    use HasFactory;

    protected $table = 'invoice_orders';

    protected $fillable = ['invoice_id', 'order_id'];

    public $timestamps = false;

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoices::class, 'invoice_id');
    }

    public function orders(): BelongsTo
    {
        return $this->belongsTo(Orders::class, 'order_id');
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
     * @return InvoiceOrders
     */
    public function setId(int $id): InvoiceOrders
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
     * @return InvoiceOrders
     */
    public function setTicketId(int $invoice_id): InvoiceOrders
    {
        $this->invoice_id = $invoice_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getOrderId(): int
    {
        return $this->order_id;
    }

    /**
     * @param int $order_id
     *
     * @return InvoiceOrders
     */
    public function setOrderId(int $order_id): InvoiceOrders
    {
        $this->order_id = $order_id;

        return $this;
    }
}
