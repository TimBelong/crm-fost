<?php

namespace App\Models;

use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int                    $id
 * @property string|null            $status
 * @property float                  $latitude
 * @property float                  $longitude
 * @property string|null            $brand
 * @property string|null            $number
 * @property Collection|CarControls $controls
 * @property CarControls            $lastControl
 * @property Carbon|null            $created_at
 * @property Carbon|null            $updated_at
 */
class Cars extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'cars';
    protected $fillable
        = [
            'status',
            'latitude',
            'longitude',
            'brand',
            'number',
        ];
    protected $visible
        = [
            'id',
            'status',
            'latitude',
            'longitude',
            'number',
            'brand',
            'text',
        ];

    public function controls(): HasMany
    {
        return $this->hasMany(CarControls::class, 'car_id', 'id');
    }

    public function lastControl(): Model|CarControls|null
    {
        return $this->controls()->latest('date')->first();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'relation');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Cars
    {
        $this->id = $id;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status = null): Cars
    {
        $this->status = $status;

        return $this;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(?string $latitude): Cars
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(?string $longitude): Cars
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function setNumber(string $number): Cars
    {
        $this->number = $number;

        return $this;
    }

    public function getLabel(): ?string
    {
        return $this->getBrand() . ' | ' . $this->getNumber();
    }

    /**
     * @return string|null
     */
    public function getBrand(): ?string
    {
        return $this->brand;
    }

    /**
     * @param string|null $brand
     *
     * @return Cars
     */
    public function setBrand(?string $brand): Cars
    {
        $this->brand = $brand;

        return $this;
    }
}

