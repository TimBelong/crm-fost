<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $invoice_id
 * @property int $material_id
 * @property int $quantity
 * @property float $total_price
 * @property Invoices $invoice
 * @property Materials $material
 */

class InvoiceHasMaterials extends Model
{
    use HasFactory;

    protected $table = 'invoice_has_materials';

    protected $fillable = ['invoice_id', 'material_id', 'quantity', 'total_price'];

    public $timestamps = false;

    public function invoices(): BelongsTo
    {
        return $this->belongsTo(Invoices::class, 'invoice_id');
    }

    public function materials(): BelongsTo
    {
        return $this->belongsTo(Materials::class, 'material_id');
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
     * @return InvoiceHasMaterials
     */
    public function setId(int $id): InvoiceHasMaterials
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * @param int $quantity
     *
     * @return InvoiceHasMaterials
     */
    public function setQuantity(int $quantity): InvoiceHasMaterials
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * @return float
     */
    public function getTotalPrice(): float
    {
        return $this->total_price;
    }

    /**
     * @param float $total_price
     *
     * @return InvoiceHasMaterials
     */
    public function setTotalPrice(float $total_price): InvoiceHasMaterials
    {
        $this->total_price = $total_price;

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
     * @return InvoiceHasMaterials
     */
    public function setInvoiceId(int $invoice_id): InvoiceHasMaterials
    {
        $this->invoice_id = $invoice_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getMaterialId(): int
    {
        return $this->material_id;
    }

    /**
     * @param int $material_id
     *
     * @return InvoiceHasMaterials
     */
    public function setMaterialId(int $material_id): InvoiceHasMaterials
    {
        $this->material_id = $material_id;

        return $this;
    }
}
