<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $shift_id
 * @property string|null $hour_start
 * @property string|null $hour_end
 * @property string|null $type
 * @property string $note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Shift $shift
 */
class ShiftRoute extends Model
{
    use HasFactory;

    protected $table = 'shift_routes';
    protected $fillable = [
        'shift_id',
        'hour_start',
        'hour_end',
        'type',
        'note',
    ];

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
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

    public function getHourStart(): ?string
    {
        return $this->hour_start;
    }

    public function setHourStart(?string $hour_start): void
    {
        $this->hour_start = $hour_start;
    }

    public function getHourEnd(): ?string
    {
        return $this->hour_end;
    }

    public function setHourEnd(?string $hour_end): void
    {
        $this->hour_end = $hour_end;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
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
