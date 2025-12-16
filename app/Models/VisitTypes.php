<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int                           $id
 * @property string                        $number
 * @property string                        $title
 * @property string|null                   $type
 * @property int                           $is_active
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property Carbon|null                   $deleted_at
 * 
 * @property-read AttendanceWageRates[]    $attendanceWageRates
 * @property-read EmployeeWageRates[]      $employeeWageRates
 */
class VisitTypes extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;

    protected $table = 'visit_types';
    
    protected $fillable = [
        'number',
        'title',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'integer',
    ];

    /**
     * Get the attendance wage rates for this visit type
     */
    public function attendanceWageRates(): HasMany
    {
        return $this->hasMany(AttendanceWageRates::class, 'visit_type_id');
    }

    /**
     * Get the employee wage rates for this visit type
     */
    public function employeeWageRates(): HasMany
    {
        return $this->hasMany(EmployeeWageRates::class, 'visit_type_id');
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
     * @return VisitTypes
     */
    public function setId(int $id): VisitTypes
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }

    /**
     * @param string $number
     *
     * @return VisitTypes
     */
    public function setNumber(string $number): VisitTypes
    {
        $this->number = $number;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return VisitTypes
     */
    public function setTitle(string $title): VisitTypes
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string|null $type
     *
     * @return VisitTypes
     */
    public function setType(?string $type): VisitTypes
    {
        $this->type = $type;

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
     * @return VisitTypes
     */
    public function setIsActive(int $is_active): VisitTypes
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
     * Check if visit type is active
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->is_active === 1;
    }

}

