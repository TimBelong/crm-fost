<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int         $id
 * @property string      $name
 * @property int|null    $priority
 * @property string|null $package_size
 * @property string|null $package_price
 * @property string|null $package_absolut_size
 * @property string|null $package_absolut_price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 */
class Materials extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $fillable
        = [
            'id',
            'name',
            'priority',
            'package_size',
            'package_price',
            'package_absolut_size',
            'package_absolut_price',
            'created_at',
            'updated_at',
        ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return Materials
     */
    public function setUserId(string $name): Materials
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getPriority(): ?int
    {
        return $this->priority;
    }

    /**
     * @param int|null $priority
     *
     * @return Materials
     */
    public function setPriority(?int $priority): Materials
    {
        $this->priority = $priority;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackageSize(): ?string
    {
        return $this->package_size;
    }

    /**
     * @param string|null $package_size
     *
     * @return Materials
     */
    public function setPackageSize(?string $package_size): Materials
    {
        $this->package_size = $package_size;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackagePrice(): ?string
    {
        return $this->package_price;
    }

    /**
     * @param string|null $package_price
     *
     * @return Materials
     */
    public function setPackagePrice(?string $package_price): Materials
    {
        $this->package_price = $package_price;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackageAbsolutSize(): ?string
    {
        return $this->package_absolut_size;
    }

    /**
     * @param string|null $package_absolut_size
     *
     * @return Materials
     */
    public function setPackageAbsolutSize(?string $package_absolut_size): Materials
    {
        $this->package_absolut_size = $package_absolut_size;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackageAbsolutPrice(): ?string
    {
        return $this->package_absolut_price;
    }

    /**
     * @param string|null $package_absolut_price
     *
     * @return Materials
     */
    public function setPackageAbsolutPrice(?string $package_absolut_price): Materials
    {
        $this->package_absolut_price = $package_absolut_price;

        return $this;
    }
}
