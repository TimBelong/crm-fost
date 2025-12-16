<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int    $id
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Tickets[] $tickets
 */
class Departments extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'departments';
    protected $fillable
        = [
            'name',
        ];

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
     * @return Departments
     */
    public function setId(int $id): Departments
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
     * @return Departments
     */
    public function setName(string $name): Departments
    {
        $this->name = $name;

        return $this;
    }

    public function tickets(): BelongsToMany
    {
        return $this->belongsToMany(
            related: Tickets::class,
            table: 'ticket_has_departments',
            foreignPivotKey: 'department_id',
            relatedPivotKey: 'ticket_id'
        );
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            related: Employees::class,
            table: 'employees_has_employees',
            foreignPivotKey: 'department_id',
            relatedPivotKey: 'employee_id'
        );
    }
}
