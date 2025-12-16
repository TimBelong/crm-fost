<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FileTypes;
use App\Filters\Filterable;
use App\Observers\EmployeeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int                           $id
 * @property int                           $company_id
 * @property string                        $pin
 * @property int                           $user_id
 * @property string                        $type
 * @property string                        $first_name
 * @property string                        $last_name
 * @property string|null                   $position
 * @property string                        $email
 * @property string|null                   $phone
 * @property string|null                   $id_document
 * @property Carbon|null                   $id_doc_valid_date
 * @property int|null                      $residence_permit
 * @property Carbon|null                   $rest_permit_valid_date
 * @property Carbon|null                   $contract_valid_from
 * @property Carbon|null                   $contract_valid_until
 * @property Carbon|null                   $last_online_time
 * @property int|null                      $overtime_rate
 * @property int|null                      $day_shift_rate
 * @property int|null                      $night_shift_rate
 * @property bool                          $is_driver
 * @property Carbon|null                   $driver_license_expiry_date
 * @property string|null                   $license_driver_number
 * @property Departments[]|Collection      $departments
 * @property EmployeeHasRoles[]|Collection $roles
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Companies[]|Collection   $companies
 * @property-read Suppliers[]|Collection   $suppliers
 * @property-read User|null                $user
 * @property-read Files                    $residencePermit
 * @property-read Files                    $employeeIdDoc
 * @property Files[]|Collection            $attachments
 * @property-read WageRates|null           $overtimeWageRate
 * @property-read WageRates|null           $dayShiftWageRate
 * @property-read WageRates|null           $nightShiftWageRate
 * @property-read Shift                    $todayShift
 * @property-read EmployeeWageRates[]|Collection $employeeWageRates
 *
 */
#[ObservedBy(EmployeeObserver::class)]
class Employees extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;

    protected $fillable
        = [
            'id',
            'user_id',
            'pin',
            'type',
            'first_name',
            'last_name',
            'position',
            'email',
            'phone',
            'id_document',
            'id_doc_valid_date',
            'residence_permit',
            'rest_permit_valid_date',
            'contract_valid_from',
            'contract_valid_until',
            'last_online_time',
            'overtime_rate',
            'day_shift_rate',
            'night_shift_rate',
            'is_driver',
            'driver_license_expiry_date',
            'license_driver_number',
            'created_at',
            'updated_at',
        ];

    protected $casts = [
        'is_driver' => 'boolean'
    ];

    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(
            Suppliers::class,
            'employee_has_supplier',
            'employee_id',
            'supplier_id'
        );
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(
            Companies::class,
            'employee_has_company',
            'employee_id',
            'company_id'
        );
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Departments::class,
            table:           'employee_has_departments',
            foreignPivotKey: 'employee_id',
            relatedPivotKey: 'department_id'
        );
    }

    public function assignedTo(): BelongsToMany
    {
        return $this->belongsToMany(
            Tickets::class,
            'ticket_has_assignees',
            'employee_id',
            'ticket_id'
        );
    }

    public function todayShift(): HasOne
    {
        return $this->hasOne(Shift::class, 'supervisor_id', 'id')
            ->whereBetween('date', [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()]);
    }

    public function residencePermit(): MorphOne
    {
        return $this->morphOne(Files::class, 'relation')
            ->where(['type' => FileTypes::EMPLOYEE_RESIDENCE_PERMIT])
            ->orderBy('created_at', 'desc');
    }

    public function employeeIdDoc(): MorphOne
    {
        return $this->morphOne(Files::class, 'relation')
            ->where(['type' => FileTypes::EMPLOYEE_ID_DOC])
            ->orderBy('created_at', 'desc');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['type' => FileTypes::EMPLOYEE_ATTACHMENT]);
    }

    public function roles(): HasMany
    {
        return $this->hasMany(EmployeeHasRoles::class, 'employee_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function overtimeWageRate(): BelongsTo
    {
        return $this->belongsTo(WageRates::class, 'overtime_rate');
    }

    public function dayShiftWageRate(): BelongsTo
    {
        return $this->belongsTo(WageRates::class, 'day_shift_rate');
    }

    public function nightShiftWageRate(): BelongsTo
    {
        return $this->belongsTo(WageRates::class, 'night_shift_rate');
    }

    public function vacations(): HasMany
    {
        return $this->hasMany(EmployeesVacation::class, 'employee_id');
    }

    public function employeeWageRates(): HasMany
    {
        return $this->hasMany(EmployeeWageRates::class, 'employee_id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @return int
     */
    public function getUserId(): int
    {
        return $this->user_id;
    }

    /**
     * @param int $user_id
     *
     * @return Employees
     */
    public function setUserId(int $user_id): Employees
    {
        $this->user_id = $user_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPin(): ?string
    {
        return $this->pin;
    }

    /**
     * @param string $pin
     *
     * @return Employees
     */
    public function setPin(string $pin): Employees
    {
        $this->pin = $pin;

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getFirstName(): string
    {
        return $this->first_name;
    }

    public function getFullName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function setFirstName(string $first_name): void
    {
        $this->first_name = $first_name;
    }

    public function getLastName(): string
    {
        return $this->last_name;
    }

    public function setLastName(string $last_name): void
    {
        $this->last_name = $last_name;
    }

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function label(): ?string
    {
        return $this->getId() . ' | ' . $this->getFirstName() . ' ' . $this->getLastName();
    }

    public function setPosition(?string $position): void
    {
        $this->position = $position;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone = null): void
    {
        $this->phone = $phone;
    }

    public function getIdDocument(): ?string
    {
        return $this->id_document;
    }

    public function setIdDocument(?string $id_document): void
    {
        $this->id_document = $id_document;
    }

    public function getIdDocValidDate(): ?Carbon
    {
        return $this->id_doc_valid_date ? Carbon::parse($this->id_doc_valid_date) : null;
    }

    public function setIdDocValidDate(?string $id_doc_valid_date): void
    {
        $this->id_doc_valid_date = $id_doc_valid_date;
    }

    public function getResidencePermit(): ?int
    {
        return $this->residence_permit;
    }

    public function setResidencePermit(?int $residence_permit): void
    {
        $this->residence_permit = $residence_permit;
    }

    public function getRestPermitValidDate(): ?Carbon
    {
        return $this->rest_permit_valid_date ? Carbon::parse($this->rest_permit_valid_date) : null;
    }

    public function setRestPermitValidDate(?string $rest_permit_valid_date): void
    {
        $this->rest_permit_valid_date = $rest_permit_valid_date;
    }

    public function getContractValidFrom(): ?Carbon
    {
        return $this->contract_valid_from ? Carbon::parse($this->contract_valid_from) : null;
    }

    public function setContractValidFrom(?string $contract_valid_from): void
    {
        $this->contract_valid_from = $contract_valid_from;
    }

    public function getContractValidUntil(): ?Carbon
    {
        return $this->contract_valid_until ? Carbon::parse($this->contract_valid_until) : null;
    }

    public function setContractValidUntil(?string $contract_valid_until): void
    {
        $this->contract_valid_until = $contract_valid_until;
    }

    public function getLastOnlineTime(): ?Carbon
    {
        return $this->last_online_time ? Carbon::parse($this->last_online_time) : null;
    }

    public function setLastOnlineTime(?Carbon $last_online_time): void
    {
        $this->last_online_time = $last_online_time;
    }

    public function getOvertimeRate(): ?int
    {
        return $this->overtime_rate;
    }

    public function setOvertimeRate(?int $overtime_rate): void
    {
        $this->overtime_rate = $overtime_rate;
    }

    public function getDayShiftRate(): ?int
    {
        return $this->day_shift_rate;
    }

    public function setDayShiftRate(?int $day_shift_rate): void
    {
        $this->day_shift_rate = $day_shift_rate;
    }

    public function getNightShiftRate(): ?int
    {
        return $this->night_shift_rate;
    }

    public function setNightShiftRate(?int $night_shift_rate): void
    {
        $this->night_shift_rate = $night_shift_rate;
    }

    public function getIsDriver(): bool
    {
        return $this->is_driver;
    }

    public function setIsDriver(bool $is_driver): void
    {
        $this->is_driver = $is_driver;
    }

    public function getDriverLicenseExpiryDate(): ?Carbon
    {
        return $this->driver_license_expiry_date ? Carbon::parse($this->driver_license_expiry_date) : null;
    }

    public function setDriverLicenseExpiryDate(?string $driver_license_expiry_date): void
    {
        $this->driver_license_expiry_date = $driver_license_expiry_date;
    }

    public function getLicenseDriverNumber(): ?string
    {
        return $this->license_driver_number;
    }

    public function setLicenseDriverNumber(?string $license_driver_number): void
    {
        $this->license_driver_number = $license_driver_number;
    }
}