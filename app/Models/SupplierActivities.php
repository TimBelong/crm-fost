<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

/**
 * @property int                  $id
 * @property string               $name
 * @property Carbon|null          $created_at
 * @property Carbon|null          $updated_at
 *
 * @property Suppliers[]|Collection $suppliers
 */
class SupplierActivities extends Model
{
    use HasFactory;
    use HasTimestamps;

    protected $fillable = [
        'name',
    ];

    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Suppliers::class,
            table:           'supplier_has_activity',
            foreignPivotKey: 'activity_id',
            relatedPivotKey: 'supplier_id'
        );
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
     * @return SupplierActivities
     */
    public function setId(int $id): SupplierActivities
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return SupplierActivities
     */
    public function setName(string $name): SupplierActivities
    {
        $this->name = $name;

        return $this;
    }
}