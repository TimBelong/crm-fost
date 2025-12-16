<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PhotoStatuses;
use App\Filters\Filterable;
use App\Helpers\Html\ModelLinkBadge;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                   $id
 * @property int|null              $car_id
 * @property string                $date
 * @property Cars|null             $car
 * @property Carbon|null           $created_at
 * @property Carbon|null           $updated_at
 * @property Carbon|null           $deleted_at
 *
 * @property-read User             $user
 * @property Collection|Files[]    $files
 * @property Collection|Files[]    $controlFiles
 * @property Collection|Comments[] $comments
 */
class CarControls extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;

    protected $table = 'car_controls';
    protected $fillable
        = [
            'car_id',
            'user_id',
            'date',
        ];
    protected $visible
        = [
            'id',
            'car_id',
            'user_id',
            'date',
        ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Cars::class, 'car_id', 'id');
    }

    public function files(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'relation');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): CarControls
    {
        $this->id = $id;

        return $this;
    }

    public function getCarId(): ?int
    {
        return $this->car_id;
    }

    public function setCarId(?int $car_Id = null): CarControls
    {
        $this->car_id = $car_Id;

        return $this;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function setDate(string $date): CarControls
    {
        $this->date = $date;

        return $this;
    }

    public function carLabel(): ?string
    {
        return $this->car ? $this->car->getLabel() : null;
    }

    public function controlFiles(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['order_status' => PhotoStatuses::CAR_CONTROL]);
    }

    public function controlFilesUrls(): array
    {
        return $this->controlFiles()->get()->map(function (Files $file) {
            return $file->getUrl();
        })->toArray();
    }

    public function getTzDate(): string
    {
        return Carbon::parse($this->getDate())?->tz(config('app.timezone_display'))?->format('d.m.Y H:i');
    }
}

