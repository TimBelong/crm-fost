<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $employee_id
 * @property string $role
 *
 * @property Employees $employee
 */

class EmployeeHasRoles extends Model
{
    use HasFactory;

    protected $table = 'employee_has_roles';

    protected $fillable = ['employee_id', 'role'];

    public $timestamps = false;

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employees::class, 'employee_id');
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
     * @return EmployeeHasRoles
     */
    public function setId(int $id): EmployeeHasRoles
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getEmployeeId(): int
    {
        return $this->employee_id;
    }

    /**
     * @param int $employee_id
     *
     * @return EmployeeHasRoles
     */
    public function setEmployeeId(int $employee_id): EmployeeHasRoles
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getRole(): string
    {
        return $this->role;
    }

    /**
     * @param string $role
     *
     * @return EmployeeHasRoles
     */
    public function setRole(string $role): EmployeeHasRoles
    {
        $this->role = $role;

        return $this;
    }

}
