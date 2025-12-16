<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Class VisitsSchedule
 *
 * @package App\Models
 * @property int                                      $id
 * @property int                                      $company_id
 * @property Carbon|null                              $date_from
 * @property Carbon|null                              $date_to
 * @property string                                   $is_active
 * @property-read Companies|null                      $company
 */
class VisitsPeriods extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'visits_periods';

    protected $fillable
        = [
            'company_id',
            'date_from',
            'date_to',
            'is_active',
        ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): VisitsPeriods
    {
        $this->id = $id;

        return $this;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function setCompanyId(int $company_id): VisitsPeriods
    {
        $this->company_id = $company_id;

        return $this;
    }

    public function getDateFrom(): ?Carbon
    {
        return $this->date_from;
    }

    public function setDateFrom(?Carbon $date_from): VisitsPeriods
    {
        $this->date_from = $date_from;

        return $this;
    }

    public function getDateTo(): ?Carbon
    {
        return $this->date_to;
    }

    public function setDateTo(?Carbon $date_to): VisitsPeriods
    {
        $this->date_to = $date_to;

        return $this;
    }

    public function getIsActive(): string
    {
        return $this->is_active;
    }

    public function setIsActive(string $is_active): VisitsPeriods
    {
        $this->is_active = $is_active;

        return $this;
    }

}
