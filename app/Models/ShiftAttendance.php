<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int                    $id
 * @property int                    $shift_id
 * @property int                    $employee_id
 * @property bool                   $absence
 * @property Carbon|null            $from
 * @property Carbon|null            $to
 * @property int                    $hours
 * @property float|null             $total
 * @property Carbon|null            $paid
 * @property string|null            $note
 * @property Carbon|null            $created_at
 * @property Carbon|null            $updated_at
 *
 * @property Shift                  $shift
 * @property Employees              $employee
 * @property WageRates[]|Collection $wageRates
 */
class ShiftAttendance extends Model
{
    use HasFactory;

    protected $table = 'shift_attendance';
    protected $fillable
        = [
            'shift_id',
            'employee_id',
            'from',
            'to',
            'hours',
            'total',
            'paid',
            'absence',
            'note',
        ];
    protected $casts
        = [
            'paid' => 'date',
            'from' => 'datetime',
            'to' => 'datetime',
        ];

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employees::class, 'employee_id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getShiftId(): int
    {
        return $this->shift_id;
    }

    public function setShiftId(int $shift_id): void
    {
        $this->shift_id = $shift_id;
    }

    public function getEmployeeId(): int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(int $employee_id): void
    {
        $this->employee_id = $employee_id;
    }

    public function getAbsence(): bool
    {
        return (bool) $this->absence;
    }

    public function setAbsence(bool $absence): void
    {
        $this->absence = $absence;
    }

    public function getFrom(): ?Carbon
    {
        return $this->from;
    }

    public function setFrom(Carbon|string|null $from): void
    {
        $this->from = $from;
    }

    public function getTo(): ?Carbon
    {
        return $this->to;
    }

    public function setTo(Carbon|string|null $to): void
    {
        $this->to = $to;
    }

    public function getHours(): int
    {
        return $this->hours;
    }

    public function setHours(int $hours): void
    {
        $this->hours = $hours;
    }

    public function getTotal(): ?float
    {
        return $this->total;
    }

    public function setTotal(?float $total): void
    {
        $this->total = $total;
    }

    public function getPaid(): ?Carbon
    {
        return $this->paid;
    }

    public function setPaid(?string $paid): void
    {
        $this->paid = $paid;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): void
    {
        $this->note = $note;
    }
}
