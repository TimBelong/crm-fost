<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FileRelationTypes;
use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int                            $id
 * @property int|null                       $client_branch_id
 * @property bool                           $locked
 * @property int|null                       $accounting_period_month
 * @property int|null                       $accounting_period_year
 * @property string|null                    $tax_mode
 * @property string|null                    $scheduling_type
 * @property int|null                       $ordering
 * @property Carbon|null                    $created_at
 * @property Carbon|null                    $updated_at
 * @property Collection|Files[]             $attachments
 * @property-read Collection|Orders[]       $orders
 * @property-read Collection|InvoiceItems[] $items
 * @property ClientBranches                 $branch
 * @property Materials[]|Collection         $materials
 */
class Invoices extends Model
{
    use Filterable;
    use HasTimestamps;

    protected $table = 'invoices';
    protected $fillable
        = [
            'client_branch_id',
            'locked',
            'accounting_period_month',
            'accounting_period_year',
            'tax_mode',
            'scheduling_type',
            'ordering',
            'created_at',
            'updated_at',
        ];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Orders::class,
            table:           'invoice_orders',
            foreignPivotKey: 'invoice_id',
            relatedPivotKey: 'order_id'
        );
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(ClientBranches::class, 'client_branch_id', 'id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            related:    InvoiceItems::class,
            foreignKey: 'invoice_id',
            localKey:   'id'
        )->select([
            'invoice_items.*', // Explicitly select all columns from invoice_items
        ]);
    }

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(
            Materials::class,
            'invoice_has_materials',
            'invoice_id',
            'material_id'
        )->withPivot(['quantity', 'total_price']);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Files::class, 'relation_id', 'id')
            ->where(['relation_type' => Invoices::class]);
    }

    public function attachmentsUrls(): array
    {
        return $this->attachments()->get()->map(function (Files $file) {
            return $file->getUrl();
        })->toArray();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Invoices
    {
        $this->id = $id;

        return $this;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranchId(?int $client_branch_id): Invoices
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    public function getBranchNumber(): string
    {
        $banchNumber = preg_replace('/[^0-9]/', '', $this->branch_number);
        $banchNumber = ltrim($banchNumber, '0');

        return $banchNumber;
    }

    public function getLocked(): ?bool
    {
        return (bool)$this->locked;
    }

    public function setLocked(?bool $locked): Invoices
    {
        $this->locked = $locked;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getAccountingPeriodMonth(): ?int
    {
        return $this->accounting_period_month;
    }

    /**
     * @param int|null $accounting_period_month
     *
     * @return Invoices
     */
    public function setAccountingPeriodMonth(?int $accounting_period_month): Invoices
    {
        $this->accounting_period_month = $accounting_period_month;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getAccountingPeriodYear(): ?int
    {
        return $this->accounting_period_year;
    }

    /**
     * @param int|null $accounting_period_year
     *
     * @return Invoices
     */
    public function setAccountingPeriodYear(?int $accounting_period_year): Invoices
    {
        $this->accounting_period_year = $accounting_period_year;

        return $this;
    }

    public function getTaxMode(): ?string
    {
        return $this->tax_mode;
    }

    public function setTaxMode(?string $tax_mode): Invoices
    {
        $this->tax_mode = $tax_mode;

        return $this;
    }

    public function getSchedulingType(): ?string
    {
        return $this->scheduling_type;
    }

    public function setSchedulingType(?string $scheduling_type): Invoices
    {
        $this->scheduling_type = $scheduling_type;

        return $this;
    }

    public function getOrdering(): ?int
    {
        return $this->ordering;
    }

    public function setOrdering(?int $ordering): Invoices
    {
        $this->ordering = $ordering;

        return $this;
    }
}
