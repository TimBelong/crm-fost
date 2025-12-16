<?php

namespace App\Models;

use App\Observers\TicketHasAssigneesObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $ticket_id
 * @property int $employee_id
 *
 * @property Tickets $ticket
 * @property Employees $employee
 */

#[ObservedBy(TicketHasAssigneesObserver::class)]
class TicketHasAssingnees extends Model
{
    use HasFactory;

    protected $table = 'ticket_has_assignees';

    protected $fillable = ['ticket_id', 'employee_id'];

    public $timestamps = false;

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Tickets::class, 'ticket_id');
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
     * @return TicketHasAssingnees
     */
    public function setId(int $id): TicketHasAssingnees
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return int
     */
    public function getTicketId(): int
    {
        return $this->ticket_id;
    }

    /**
     * @param int $ticket_id
     *
     * @return TicketHasAssingnees
     */
    public function setTicketId(int $ticket_id): TicketHasAssingnees
    {
        $this->ticket_id = $ticket_id;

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
     * @return TicketHasAssingnees
     */
    public function setEmployeeId(int $employee_id): TicketHasAssingnees
    {
        $this->employee_id = $employee_id;

        return $this;
    }
}
