<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $department_id
 * @property int $employee_id
 *
 * @property Departments $department
 * @property Employees $employee
 */

class DepartmentHasEmployees extends Model
{
    use HasFactory;

    protected $table = 'department_has_employees';

    protected $fillable = ['department_id', 'employee_id'];

    public $timestamps = false;

    public function department(): BelongsTo
    {
        return $this->belongsTo(Departments::class, 'department_id');
    }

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
     * @return DepartmentHasEmployees
     */
    public function setId(int $id): DepartmentHasEmployees
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getDepartmentId(): int
    {
        return $this->department_id;
    }

    /**
     * @param int $department_id
     *
     * @return DepartmentHasEmployees
     */
    public function setTicketId(int $department_id): DepartmentHasEmployees
    {
        $this->department_id = $department_id;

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
     * @return DepartmentHasEmployees
     */
    public function setEmployeeId(int $employee_id): DepartmentHasEmployees
    {
        $this->employee_id = $employee_id;

        return $this;
    }
}
