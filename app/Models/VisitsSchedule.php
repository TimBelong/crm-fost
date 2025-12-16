<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatuses;
use App\Enums\PhotoStatuses;
use App\Enums\VisitTypes;
use App\Filters\Filterable;
use App\Observers\VisitsScheduleObserver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

/**
 * Class VisitsSchedule
 *
 * @package App\Models
 * @property int                                      $id
 * @property int                                      $parent_visit_id
 * @property int|null                                 $client_branch_id
 * @property int                                      $car_id
 * @property string|null                              $type
 * @property bool                                     $is_fixed_price
 * @property float|null                               $fixed_price_amount
 * @property int                                      $employee_id
 * @property string                                   $date
 * @property string                                   $status
 * @property int|null                                 $manager_approved
 * @property int|null                                 $client_approved
 * @property string|null                              $scheduled_start_time
 * @property string|null                              $scheduled_end_time
 * @property Carbon|null                              $created_at
 * @property Carbon|null                              $updated_at
 * @property Carbon|null                              $work_start_datetime
 * @property Carbon|null                              $work_end_datetime
 * @property int|null                                 $staff_qty
 * @property-read Companies|null                      $company
 * @property-read ClientBranches|null                 $clientBranch
 * @property-read Collection|VisitsScheduleServices[] $services
 * @property-read Collection|Orders[]                 $orders
 * @property-read Collection|Orders[]                 $activeOrders
 * @property-read Collection|Invoices                 $invoice
 * @property-read Collection|Files[]                  $files
 * @property-read Collection|Orders[]                 $ordersWithoutInvoices
 * @property-read Collection|Orders[]                 $ordersWithInvoices
 * @property-read int|null                            $services_count
 * @property Cars                                     $car
 * @property Employees                                $employee
 * @property Collection|Files[]                       $visitFiles
 * @property Collection|Files[]                       $outOfOrderFiles
 * @property Notifications                            $notifications
 * @property Collection|Comments[]                    $comments
 * @property Materials[]|Collection                   $materials
 * @property ShiftVisit|null                          $shiftVisit
 * @property Shift[]|Collection|null                  $shifts
 * @property Shift|null                               $shift
 * @property VisitsSchedule|null                      $parent
 */
#[ObservedBy(VisitsScheduleObserver::class)]
class VisitsSchedule extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use Notifiable;
    use SoftDeletes;

    protected $table = 'visits_schedule';
    protected $fillable
        = [
            'parent_visit_id',
            'client_branch_id',
            'date',
            'status',
            'car_id',
            'employee_id',
            'manager_approved',
            'client_approved',
            'scheduled_start_time',
            'scheduled_end_time',
            'work_start_datetime',
            'work_end_datetime',
            'staff_qty',
            'type',
            'is_fixed_price',
            'fixed_price_amount',
        ];
    protected $casts
        = [
            'work_start_datetime' => 'datetime:Y-m-d H:i:s',
            'work_end_datetime' => 'datetime:Y-m-d H:i:s',
            'is_fixed_price' => 'boolean',
        ];

    public function company(): HasOneThrough
    {
        return $this->hasOneThrough(
            Companies::class,
            ClientBranches::class,
            'id',
            'id',
            'client_branch_id',
            'company_id'
        );
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Orders::class,
            table:           'order_has_visits',
            foreignPivotKey: 'visit_id',
            relatedPivotKey: 'order_id'
        );
    }

    public function activeOrders(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Orders::class,
            table:           'order_has_visits',
            foreignPivotKey: 'visit_id',
            relatedPivotKey: 'order_id'
        )->whereNotIn('orders.status', [
            OrderStatuses::CANCELED,
        ]);
    }

    public function activeOrdersWithParent(): Collection
    {
        $own = $this->relationLoaded('activeOrders')
            ? $this->getRelation('activeOrders')
            : $this->activeOrders()->get();

        $parentOrders = $this->parent
            ? ($this->parent->relationLoaded('activeOrders')
                ? $this->parent->getRelation('activeOrders')
                : $this->parent->activeOrders()->get())
            : collect();

        return $own->merge($parentOrders)->unique('id')->values();
    }

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Materials::class,
            table:           'visit_has_materials',
            foreignPivotKey: 'visit_id',
            relatedPivotKey: 'material_id'
        );
    }

    public function shifts(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Shift::class,
            table:           'shift_visits',
            foreignPivotKey: 'visit_id',
            relatedPivotKey: 'shift_id'
        );
    }

    public function firstShift(): ?Shift
    {
        return $this->shifts()->first();
    }

    public function hasShift(): bool
    {
        return $this->firstShift() instanceof Shift;
    }

    public function invoice(): HasOneThrough
    {
        return $this->hasOneThrough(
            Invoices::class,
            InvoiceItems::class,
            'visit_date_id',
            'id',
            'id',
            'invoice_id'
        );
    }

    public function ordersWithoutInvoices(): BelongsToMany
    {
        return $this->orders()->where('status', '!=', OrderStatuses::CANCELED)->whereDoesntHave('invoices');
    }

    public function ordersWithInvoices(): BelongsToMany
    {
        return $this->orders()->whereHas('invoices');
    }

    public function files(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation');
    }

    public function visitFiles(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['order_status' => PhotoStatuses::VISIT]);
    }

    public function visitFilesUrls(): array
    {
        return $this->visitFiles()->get()->map(function (Files $file) {
            return $file->getFullUrl();
        })->toArray();
    }

    public function outOfOrderFiles(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['order_status' => PhotoStatuses::OUT_OF_ORDER]);
    }

    public function outOfOrderFilesUrls(): array
    {
        return $this->outOfOrderFiles()->get()->map(function (Files $file) {
            return $file->getFullUrl();
        })->toArray();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'relation');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notifications::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class, 'parent_visit_id');
    }

    public function receivesBroadcastNotificationsOn(): string
    {
        return 'notifications';
    }

    public function clientBranch()
    {
        return $this->belongsTo(ClientBranches::class);
    }

    public function hasBranch(): bool
    {
        return $this->clientBranch instanceof ClientBranches;
    }

    public function car()
    {
        return $this->belongsTo(Cars::class, 'car_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employees::class, 'employee_id');
    }

    public function getCar(): Cars
    {
        return $this->car;
    }

    public function setCar(Cars $car): VisitsSchedule
    {
        $this->car = $car;

        return $this;
    }

    public function getEmployee(): Employees
    {
        return $this->employee;
    }

    public function setEmployee(Employees $employee): VisitsSchedule
    {
        $this->employee = $employee;

        return $this;
    }

    public function services(): HasMany
    {
        return $this->hasMany(VisitsScheduleServices::class, 'visit_schedule_id');
    }

    public function getServicesCountAttribute(): int
    {
        return $this->services()->count();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): VisitsSchedule
    {
        $this->id = $id;

        return $this;
    }

    public function getParentId(): ?int
    {
        return $this->parent_visit_id;
    }

    public function setParentId(int $parent_id): VisitsSchedule
    {
        $this->parent_visit_id = $parent_id;

        return $this;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranchId(?int $client_branch_id): VisitsSchedule
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): VisitsSchedule
    {
        $this->type = $type;

        return $this;
    }

    public function getIsFixedPrice(): bool
    {
        return $this->is_fixed_price;
    }

    public function setIsFixedPrice(bool $is_fixed_price): VisitsSchedule
    {
        $this->is_fixed_price = $is_fixed_price;

        return $this;
    }

    public function getFixedPriceAmount(): ?float
    {
        return $this->fixed_price_amount;
    }

    public function setFixedPriceAmount(?float $fixed_price_amount): VisitsSchedule
    {
        $this->fixed_price_amount = $fixed_price_amount;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCarId(): ?int
    {
        return $this->car_id;
    }

    /**
     * @param int $car_id
     *
     * @return VisitsSchedule
     */
    public function setCarId(int $car_id): VisitsSchedule
    {
        $this->car_id = $car_id;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    /**
     * @param int|null $employee_id
     *
     * @return VisitsSchedule
     */
    public function setEmployeeId(?int $employee_id): VisitsSchedule
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function setDate(string $date): VisitsSchedule
    {
        $this->date = $date;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): VisitsSchedule
    {
        $this->status = $status;

        return $this;
    }

    public function getWorkStartDatetime(): ?Carbon
    {
        return $this->work_start_datetime;
    }

    public function setWorkStartDatetime(?Carbon $work_start_datetime): VisitsSchedule
    {
        $this->work_start_datetime = $work_start_datetime;

        return $this;
    }

    public function getWorkEndDatetime(): ?Carbon
    {
        return $this->work_end_datetime;
    }

    public function setWorkEndDatetime(?Carbon $work_end_datetime): VisitsSchedule
    {
        $this->work_end_datetime = $work_end_datetime;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getManagerApproved(): ?int
    {
        return $this->manager_approved;
    }

    /**
     * @param int|null $manager_approved
     *
     * @return VisitsSchedule
     */
    public function setManagerApproved(?int $manager_approved): VisitsSchedule
    {
        $this->manager_approved = $manager_approved;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getClientApproved(): ?int
    {
        return $this->client_approved;
    }

    /**
     * @param int|null $client_approved
     *
     * @return VisitsSchedule
     */
    public function setClientApproved(?int $client_approved): VisitsSchedule
    {
        $this->client_approved = $client_approved;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getStaffQty(): ?int
    {
        return $this->staff_qty;
    }

    /**
     * @param int|null $staff_qty
     *
     * @return VisitsSchedule
     */
    public function setStaffQty(?int $staff_qty): VisitsSchedule
    {
        $this->staff_qty = $staff_qty;

        return $this;
    }

    public function getScheduledStartTime(): ?string
    {
        return $this->scheduled_start_time;
    }

    public function setScheduledStartTime(?string $scheduled_start_time): VisitsSchedule
    {
        $this->scheduled_start_time = $scheduled_start_time;

        return $this;
    }

    public function getScheduledEndTime(): ?string
    {
        return $this->scheduled_end_time;
    }

    public function setScheduledEndTime(?string $scheduled_end_time): VisitsSchedule
    {
        $this->scheduled_end_time = $scheduled_end_time;

        return $this;
    }

    public function hasInvoice(): bool
    {
        return $this->invoice instanceof Invoices;
    }

    public function isNonSchedule(): bool
    {
        return in_array($this->type, [VisitTypes::ACCIDENT, VisitTypes::REGULAR]);
    }

    public function getShiftAssignedEmployeesAttribute()
    {
        return $this->shifts
            ->flatMap->shiftAttendance
            ->map->employee
            ->unique('id')
            ->filter();
    }
}
