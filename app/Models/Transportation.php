<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int    $id
 * @property string $name
 * @property float  $amount
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Tickets[] $tickets
 */
class Transportation extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'transportation';
    protected $fillable
        = [
            'name',
            'amount'
        ];

    public function clientBranches(): HasMany
    {
        return $this->hasMany(ClientBranches::class, 'transportation_id', 'id');
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     *
     * @return Transportation
     */
    public function setId(int $id): Transportation
    {
        $this->id = $id;

        return $this;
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
     * @return Transportation
     */
    public function setName(string $name): Transportation
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return float
     */
    public function getAmount(): float
    {
        return $this->amount;
    }

    /**
     * @param float $amount
     *
     * @return Transportation
     */
    public function setAmount(float $amount): Transportation
    {
        $this->amount = $amount;

        return $this;
    }

    public function getLabel(): string
    {
        return $this->getName() . ' | ' . $this->getAmount();
    }
}