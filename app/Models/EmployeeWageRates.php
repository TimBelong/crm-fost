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
 * @property int                $employee_id
 * @property float              $amount
 * @property Carbon|null        $created_at
 * @property Carbon|null        $updated_at
 * @property Carbon|null        $deleted_at
 * 
 * @property-read VisitTypes    $visitType
 * @property-read Employees     $employee
 */
class EmployeeWageRates extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;

    protected $table = 'employee_wage_rates';
    
    protected $fillable = [
        'visit_type_id',
        'employee_id',
        'amount',
    ];

    protected $casts = [
        'visit_type_id' => 'integer',
        'employee_id' => 'integer',
        'amount' => 'float',
    ];

    /**
     * Get the visit type that owns this wage rate
     */
    public function visitType(): BelongsTo
    {
        return $this->belongsTo(VisitTypes::class, 'visit_type_id');
    }

    /**
     * Get the employee that owns this wage rate
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employees::class, 'employee_id');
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
     * @return EmployeeWageRates
     */
    public function setId(int $id): EmployeeWageRates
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
     * @return EmployeeWageRates
     */
    public function setVisitTypeId(int $visit_type_id): EmployeeWageRates
    {
        $this->visit_type_id = $visit_type_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getEmployeeId(): int
    {
        return $this->employee_id;
    }

    /**
     * @param int $employee_id
     *
     * @return EmployeeWageRates
     */
    public function setEmployeeId(int $employee_id): EmployeeWageRates
    {
        $this->employee_id = $employee_id;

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
     * @return EmployeeWageRates
     */
    public function setAmount(float $amount): EmployeeWageRates
    {
        $this->amount = $amount;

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
     * Get visit type label from related model
     *
     * @return string
     */
    public function getVisitTypeLabel(): string
    {
        return $this->visitType ? $this->visitType->getTitle() : '';
    }

    /**
     * Get employee full name from related model
     *
     * @return string
     */
    public function getEmployeeFullName(): string
    {
        return $this->employee ? $this->employee->getFullName() : '';
    }

    /**
     * Get formatted amount with currency
     *
     * @return string
     */
    public function getFormattedAmount(): string
    {
        return number_format($this->amount, 2) . ' €';
    }
}

