<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class VisitsScheduleServices
 *
 * @package App\Models
 * @property int                      $id
 * @property int                      $visit_schedule_id
 * @property int                      $service_id
 * @property-read VisitsSchedule|null $visitSchedule
 * @property-read Services|null       $service
 * @property-read int|null            $services_count
 */
class VisitsScheduleServices extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'visits_schedule_services';
    protected $fillable
        = [
            'visit_schedule_id',
            'service_id',
        ];

    public function visitSchedule(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Services::class);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): VisitsScheduleServices
    {
        $this->id = $id;

        return $this;
    }

    public function getVisitScheduleId(): int
    {
        return $this->visit_schedule_id;
    }

    public function setVisitScheduleId(int $visit_schedule_id): VisitsScheduleServices
    {
        $this->visit_schedule_id = $visit_schedule_id;

        return $this;
    }

    public function getServiceId(): int
    {
        return $this->service_id;
    }

    public function setServiceId(int $service_id): VisitsScheduleServices
    {
        $this->service_id = $service_id;

        return $this;
    }
}
