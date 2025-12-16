<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationTypes;
use App\Observers\NotificationObserver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

/**
 * @property int            $id
 * @property string         $type
 * @property string         $contact_type
 * @property string         $status
 * @property string         $content
 * @property string         $contact
 * @property int            $user
 * @property int|null       $client_id
 * @property int|null       $order_id
 * @property int|null       $visit_id
 * @property int|null       $ticket_id
 * @property int|null       $employee_id
 * @property int|null       $supervisor_id
 * @property int|null       $comment_id
 * @property Carbon|null    $remind_date
 * @property Carbon         $created_at
 * @property Carbon         $updated_at
 *
 * @property Clients        $client
 * @property VisitsSchedule $visit
 * @property Tickets        $ticket
 * @property Employees      $employee
 * @property Employees      $supervisor
 * @property Comments       $comment
 */
#[ObservedBy(NotificationObserver::class)]
class Notifications extends Model
{
    use HasFactory;
    use Notifiable;

    protected $table = 'notifications';
    protected $fillable
        = [
            'type',
            'contact_type',
            'status',
            'content',
            'contact',
            'user',
            'client_id',
            'visit_id',
            'ticket_id',
            'employee_id',
            'supervisor_id',
            'comment_id',
            'remind_date',
        ];

    /**
     * Get the notification's delivery channels.
     * this method is used!!! to determine which channels the notification will be delivered through.
     * do not remove this method, mails will not be sent
     */
    public function routeNotificationForMail(): string
    {
        return $this->getContact();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Clients::class);
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(VisitsSchedule::class, 'visit_id');
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Tickets::class, 'ticket_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employees::class, 'employee_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Employees::class, 'supervisor_id');
    }

    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comments::class, 'comment_id');
    }

    public function getRemindDate(): ?Carbon
    {
        return $this->remind_date;
    }

    public function setRemindDate(?Carbon $remind_date): Notifications
    {
        $this->remind_date = $remind_date;

        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): Notifications
    {
        $this->type = $type;

        return $this;
    }

    public function getContactType(): string
    {
        return $this->contact_type;
    }

    public function setContactType(string $contact_type): Notifications
    {
        $this->contact_type = $contact_type;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): Notifications
    {
        $this->status = $status;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): Notifications
    {
        $this->content = $content;

        return $this;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function setContact(?string $contact): Notifications
    {
        $this->contact = $contact;

        return $this;
    }

    public function getUser(): ?int
    {
        return $this->user;
    }

    public function setUser(?int $user): Notifications
    {
        $this->user = $user;

        return $this;
    }

    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    public function setClientId(?int $client_id): Notifications
    {
        $this->client_id = $client_id;

        return $this;
    }

    public function getOrderId(): ?int
    {
        return $this->order_id;
    }

    public function setOrderId(?int $order_id): Notifications
    {
        $this->order_id = $order_id;

        return $this;
    }

    public function getVisitId(): ?int
    {
        return $this->visit_id;
    }

    public function setVisitId(?int $visit_id): Notifications
    {
        $this->visit_id = $visit_id;

        return $this;
    }

    public function getTicketId(): ?int
    {
        return $this->ticket_id;
    }

    public function setTicketId(?int $ticket_id): Notifications
    {
        $this->ticket_id = $ticket_id;

        return $this;
    }

    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(?int $employee_id): Notifications
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    public function getSupervisorId(): ?int
    {
        return $this->supervisor_id;
    }

    public function setSupervisorId(?int $supervisor_id): Notifications
    {
        $this->supervisor_id = $supervisor_id;

        return $this;
    }

    public function getCommentId(): ?int
    {
        return $this->comment_id;
    }

    public function setCommentId(?int $comment_id): Notifications
    {
        $this->comment_id = $comment_id;

        return $this;
    }

    public function isReminder(): bool
    {
        return $this->getType() === NotificationTypes::TASK_REMINDER;
    }
}
