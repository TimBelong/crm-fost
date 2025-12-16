<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $visit_id
 * @property int $shift_id
 *
 * @property VisitsSchedule $visit
 * @property Shift $shift
 */
class ShiftVisit extends Model
{
    use HasFactory;

    protected $table = 'shift_visits';
    public $timestamps = false;

    protected $fillable = [
        'visit_id',
        'shift_id',
    ];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class, 'visit_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getVisitId(): int
    {
        return $this->visit_id;
    }

    public function setVisitId(int $visit_id): void
    {
        $this->visit_id = $visit_id;
    }

    public function getShiftId(): int
    {
        return $this->shift_id;
    }

    public function setShiftId(int $shift_id): void
    {
        $this->shift_id = $shift_id;
    }
}
