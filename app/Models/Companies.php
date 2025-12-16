<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int         $id
 * @property string      $type
 * @property string      $name
 * @property string      $code
 * @property string      $logo
 * @property string      $small_logo
 *
 * @property Employees[] $employees
 * @property Suppliers[] $suppliers
 * @property Tickets[]   $tickets
 */
class Companies extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'companies';
    protected $fillable
        = [
            'type',
            'name',
            'code',
            'logo',
            'small_logo',
        ];

    public function employees(): HasMany
    {
        return $this->hasMany(Employees::class);
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Suppliers::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Tickets::class);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getLogo(): string
    {
        return $this->logo ?? 'google-tag-manager.svg';
    }

    public function setLogo(string $logo): void
    {
        $this->logo = $logo;
    }

    public function getSmallLogo(): string
    {
        return $this->small_logo ?? 'google-tag-manager.svg';
    }

    public function setSmallLogo(string $small_logo): void
    {
        $this->small_logo = $small_logo;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): void
    {
        $this->code = $code;
    }
}
