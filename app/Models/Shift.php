<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FileTypes;
use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int                          $id
 * @property string                       $date
 * @property int                          $supervisor_id
 * @property string|null                  $visit_time
 * @property string|null                  $work_start_time
 * @property Carbon|null                  $work_start_datetime
 * @property Carbon|null                  $work_end_datetime
 * @property string|null                  $meeting_point
 * @property bool                         $has_discount
 * @property Carbon|null                  $confirmed_at
 * @property Carbon|null                  $created_at
 * @property Carbon|null                  $updated_at
 * @property Carbon|null                  $deleted_at
 *
 * @property Employees                    $supervisor
 * @property ShiftVisit[]|Collection      $shiftVisits
 * @property ShiftVisit[]|Collection      $visits
 * @property ShiftAttendance[]|Collection $shiftAttendance
 * @property ShiftRoute[]|Collection      $shiftRoutes
 * @property Files[]|Collection           $attachments
 */
class Shift extends Model
{
    use HasFactory;
    use Filterable;

    protected $table = 'shifts';
    protected $fillable
        = [
            'date',
            'supervisor_id',
            'visit_time',
            'work_start_time',
            'work_start_datetime',
            'work_end_datetime',
            'meeting_point',
            'has_discount',
            'confirmed_at'
        ];

    protected $casts = [
        'has_discount' => 'boolean',
        'confirmed_at' => 'datetime',
        'work_start_datetime' => 'datetime:Y-m-d H:i:s',
        'work_end_datetime' => 'datetime:Y-m-d H:i:s'
    ];

    public function attachments(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')->where(['type' => FileTypes::SHIFT]);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Employees::class, 'supervisor_id');
    }

    public function shiftVisits(): HasMany
    {
        return $this->hasMany(ShiftVisit::class, 'shift_id');
    }

    public function visits(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         VisitsSchedule::class,
            table:           'shift_visits',
            foreignPivotKey: 'shift_id',
            relatedPivotKey: 'visit_id'
        );
    }

    public function shiftAttendance(): HasMany
    {
        return $this->hasMany(ShiftAttendance::class, 'shift_id');
    }

    public function shiftRoutes(): HasMany
    {
        return $this->hasMany(ShiftRoute::class, 'shift_id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function setDate(string $date): void
    {
        $this->date = $date;
    }

    public function getSupervisorId(): int
    {
        return $this->supervisor_id;
    }

    public function setSupervisorId(int $supervisorId): void
    {
        $this->supervisor_id = $supervisorId;
    }

    public function getVisitTime(): ?string
    {
        return $this->visit_time;
    }

    public function setVisitTime(?string $visitTime): void
    {
        $this->visit_time = $visitTime;
    }

    public function getWorkStartTime(): ?string
    {
        return $this->work_start_time;
    }

    public function setWorkStartTime(?string $workStartTime): void
    {
        $this->work_start_time = $workStartTime;
    }

    public function getMeetingPoint(): ?string
    {
        return $this->meeting_point;
    }

    public function setMeetingPoint(?string $meetingPoint): void
    {
        $this->meeting_point = $meetingPoint;
    }

    public function getHasDiscount(): bool
    {
        return $this->has_discount ?? false;
    }

    public function setHasDiscount(?bool $hasDiscount): void
    {
        $this->has_discount = $hasDiscount ?? false;
    }

    public function getConfirmedAt(): ?Carbon
    {
        return $this->confirmed_at;
    }

    public function setConfirmedAt(?Carbon $confirmed_at): Shift
    {
        $this->confirmed_at = $confirmed_at;

        return $this;
    }

    public function getWorkStartDatetime(): ?Carbon
    {
        return $this->work_start_datetime;
    }

    public function setWorkStartDatetime(?Carbon $work_start_datetime): Shift
    {
        $this->work_start_datetime = $work_start_datetime;

        return $this;
    }

    public function getWorkEndDatetime(): ?Carbon
    {
        return $this->work_end_datetime;
    }

    public function setWorkEndDatetime(?Carbon $work_end_datetime): Shift
    {
        $this->work_end_datetime = $work_end_datetime;

        return $this;
    }
} 