<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $supplier_id
 * @property int $activity_id
 *
 * @property Suppliers $supplier
 * @property SupplierActivities $activity
 */
class SupplierHasActivity extends Model
{
    use HasFactory;

    protected $table = 'supplier_has_activity';

    protected $fillable = ['supplier_id', 'activity_id'];

    public $timestamps = false;

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Suppliers::class, 'supplier_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(SupplierActivities::class, 'activity_id');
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
     * @return SupplierHasActivity
     */
    public function setId(int $id): SupplierHasActivity
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getSupplierId(): int
    {
        return $this->supplier_id;
    }

    /**
     * @param int $supplier_id
     *
     * @return SupplierHasActivity
     */
    public function setSupplierId(int $supplier_id): SupplierHasActivity
    {
        $this->supplier_id = $supplier_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getActivityId(): int
    {
        return $this->activity_id;
    }

    /**
     * @param int $activity_id
     *
     * @return SupplierHasActivity
     */
    public function setActivityId(int $activity_id): SupplierHasActivity
    {
        $this->activity_id = $activity_id;

        return $this;
    }
}