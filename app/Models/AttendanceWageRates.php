<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int                $id
 * @property int                $visit_type_id
 * @property float              $amount
 * @property int                $is_active
 * @property string             $type
 * @property Carbon|null        $created_at
 * @property Carbon|null        $updated_at
 * @property Carbon|null        $deleted_at
 * 
 * @property-read VisitTypes    $visitType
 */
class AttendanceWageRates extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;

    protected $table = 'attendance_wage_rates';
    
    protected $fillable = [
        'visit_type_id',
        'amount',
        'type',
        'is_active',
    ];

    protected $casts = [
        'visit_type_id' => 'integer',
        'amount' => 'float',
        'is_active' => 'integer',
    ];

    /**
     * Get the visit type that owns this wage rate
     */
    public function visitType(): BelongsTo
    {
        return $this->belongsTo(VisitTypes::class, 'visit_type_id');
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
     * @return AttendanceWageRates
     */
    public function setId(int $id): AttendanceWageRates
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getVisitTypeId(): int
    {
        return $this->visit_type_id;
    }

    /**
     * @param int $visit_type_id
     *
     * @return AttendanceWageRates
     */
    public function setVisitTypeId(int $visit_type_id): AttendanceWageRates
    {
        $this->visit_type_id = $visit_type_id;

        return $this;
    }

    /**
     * @return float
     */
    public function getAmount(): float
    {
        return $this->amount;
    }

    /**
     * @param float $amount
     *
     * @return AttendanceWageRates
     */
    public function setAmount(float $amount): AttendanceWageRates
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return int
     */
    public function getIsActive(): int
    {
        return $this->is_active;
    }

    /**
     * @param int $is_active
     *
     * @return AttendanceWageRates
     */
    public function setIsActive(int $is_active): AttendanceWageRates
    {
        $this->is_active = $is_active;

        return $this;
    }

    /**
     * @return Carbon|null
     */
    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    /**
     * @return Carbon|null
     */
    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    /**
     * @return Carbon|null
     */
    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    /**
     * Check if wage rate is active
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->is_active === 1;
    }

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return AttendanceWageRates
     */
    public function setType(string $type): AttendanceWageRates
    {
        $this->type = $type;

        return $this;
    }
}

