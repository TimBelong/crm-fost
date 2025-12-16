<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AuditLogEvents;
use App\Enums\NotificationTypes;
use App\Enums\TicketPriorities;
use App\Enums\TicketStatuses;
use App\Enums\TicketTypes;
use App\Filters\Filterable;
use App\Models\Relations\AuditableBelongsToMany;
use App\Observers\TicketsObserver;
use App\Repositories\EmployeesRepository;
use App\Traits\Auditable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                        $id
 * @property int|null                   $parent_id
 * @property string                     $title
 * @property string                     $description
 * @property string                     $content
 * @property int|null                   $company_id
 * @property string|null                $status
 * @property int                        $supervisor_id
 * @property bool                       $expired
 * @property string|null                $priority
 * @property string|null                $type
 * @property int|null                   $recurrence
 * @property int|null                   $expired_siblings_count
 * @property string|null                $expired_ticket_ids
 * @property int|null                   $created_by
 * @property Carbon|null                $due_date
 * @property Carbon|null                $recurring_date
 * @property Carbon|null                $remind_date
 * @property Carbon|null                $resolved_at
 * @property Carbon|null                $closed_at
 * @property Carbon|null                $reopened_at
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 *
 * @property Companies                  $company
 * @property User                       $creator
 * @property Tickets                    $parent
 * @property Departments[]|Collection   $departments
 * @property Employees                  $supervisor
 * @property Collection|Comments[]      $comments
 * @property Employees[]|Collection     $assignedTo
 * @property Collection|Files[]         $attachments
 * @property Collection|AuditLogs[]     $auditLogs
 * @property Collection|Tickets[]       $children
 * @property Collection|Tickets[]       $activeChildren
 * @property Collection|Notifications[] $reminders
 */
#[ObservedBy(TicketsObserver::class)]
class Tickets extends BaseModel
{
    use HasFactory;
    use Filterable;
    use HasTimestamps;
    use SoftDeletes;
    use Auditable;

    protected array $loggableRelations
        = [
            'departments',
            'assignedTo',
            'attachments',
            'comments',
            'supervisor',
            'creator',
        ];
    protected array $excludeFromAudit = ['updated_at', 'parent_id', 'id'];
    protected $table = 'tickets';
    protected $fillable
        = [
            'parent_id',
            'title',
            'description',
            'content',
            'company_id',
            'status',
            'type',
            'recurrence',
            'supervisor_id',
            'priority',
            'created_by',
            'due_date',
            'recurring_date',
            'remind_date',
            'resolved_at',
            'closed_at',
            'reopened_at',
        ];
    protected $casts
        = [
            'expired' => 'boolean',
        ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class, 'company_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Employees::class, 'supervisor_id');
    }

    public function parent()
    {
        return $this->belongsTo(Tickets::class, 'parent_id', 'id')->withTrashed();
    }

    public function children(): HasMany
    {
        return $this->hasMany(Tickets::class, 'parent_id');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Notifications::class, 'ticket_id', 'id')
            ->where('type', NotificationTypes::TASK_REMINDER);
    }

    public function activeChildren(string $sort = 'desc'): HasMany
    {
        return $this->children()
            ->where('due_date', '>', now())
            ->where('expired', 0)
            ->orderBy('due_date', $sort);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function departments(): AuditableBelongsToMany
    {
        return $this->belongsToMany(
            related:         Departments::class,
            table:           'ticket_has_departments',
            foreignPivotKey: 'ticket_id',
            relatedPivotKey: 'department_id'
        )->select(['departments.id', 'departments.name']);
    }

    public function assignedTo(): AuditableBelongsToMany
    {
        return $this->belongsToMany(
            related:         Employees::class,
            table:           'ticket_has_assignees',
            foreignPivotKey: 'ticket_id',
            relatedPivotKey: 'employee_id'
        )->select(['employees.id', 'employees.first_name', 'employees.last_name', 'employees.email']);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notifications::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'relation');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation');
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLogs::class, 'model');
    }

    public function attachmentsUrls(): array
    {
        return $this->attachments()->get()->map(function (Files $file) {
            return $file->getUrl();
        })->toArray();
    }

    public function getCreatedAtAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function getUpdatedAtAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function getDueDateAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function getResolvedAtAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function getClosedAtAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function getReopenedAtAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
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
     * @return Tickets
     */
    public function setId(int $id): Tickets
    {
        $this->id = $id;

        return $this;
    }

    public function getExpiredSiblingsCountAttribute(): int
    {
        return $this->expired_siblings_count ?? 0;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return Tickets
     */
    public function setTitle(string $title): Tickets
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return Tickets
     */
    public function setDescription(string $description): Tickets
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return string
     */
    public function getContent(): string
    {
        return $this->content;
    }

    /**
     * @param string $content
     *
     * @return Tickets
     */
    public function setContent(string $content): Tickets
    {
        $this->content = $content;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    /**
     * @param int|null $company_id
     *
     * @return Tickets
     */
    public function setCompanyId(?int $company_id): Tickets
    {
        $this->company_id = $company_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param string|null $status
     *
     * @return Tickets
     */
    public function setStatus(?string $status): Tickets
    {
        $this->status = $status;

        return $this;
    }

    public function getSupervisor(): Employees
    {
        return $this->supervisor;
    }

    public function setSupervisor(Employees $supervisor): Tickets
    {
        $this->supervisor = $supervisor;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getSupervisorId(): ?int
    {
        return $this->supervisor_id;
    }

    /**
     * @param int $supervisor_id
     *
     * @return Tickets
     */
    public function setSupervisorId(int $supervisor_id): Tickets
    {
        $this->supervisor_id = $supervisor_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPriority(): ?string
    {
        return $this->priority;
    }

    /**
     * @param string|null $priority
     *
     * @return Tickets
     */
    public function setPriority(?string $priority): Tickets
    {
        $this->priority = $priority;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string|null $type
     *
     * @return Tickets
     */
    public function setType(?string $type): Tickets
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getRecurrence(): ?int
    {
        return $this->recurrence;
    }

    /**
     * @param int|null $recurrence
     *
     * @return Tickets
     */
    public function setRecurrence(?int $recurrence): Tickets
    {
        $this->recurrence = $recurrence;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    /**
     * @param int|null $created_by
     *
     * @return Tickets
     */
    public function setCreatedBy(?int $created_by): Tickets
    {
        $this->created_by = $created_by;

        return $this;
    }

    /**
     * @return Carbon|null
     */
    public function getDueDate(): ?Carbon
    {
        return $this->due_date;
    }

    /**
     * @param Carbon|null $due_date
     *
     * @return Tickets
     */
    public function setDueDate(?Carbon $due_date): Tickets
    {
        $this->due_date = $due_date;

        return $this;
    }

    public function isDueDateChanged(?Carbon $newDueDate): bool
    {
        if (empty($newDueDate)) {
            return false;
        }

        return $this->due_date->ne($newDueDate);
    }

    public function isRemindDateChanged(?Carbon $newRemindDate): bool
    {
        if (empty($newRemindDate)) {
            return false;
        }

        return Carbon::parse($this->remind_date)->ne($newRemindDate);
    }

    public function isStatusChanged(string $newStatus): bool
    {
        return $this->getStatus() !== $newStatus;
    }

    public function isSupervisorChanged(int $newSupervisorId): bool
    {
        return $this->getSupervisorId() !== $newSupervisorId;
    }

    public function isResolved(): bool
    {
        return $this->getStatus() === TicketStatuses::RESOLVED;
    }

    public function isClosed(): bool
    {
        return $this->getStatus() === TicketStatuses::CLOSED;
    }

    public function isReopened(): bool
    {
        return $this->getStatus() === TicketStatuses::REOPENED;
    }

    public function isSolving(): bool
    {
        return in_array(
            $this->getStatus(),
            [TicketStatuses::IN_PROGRESS, TicketStatuses::REOPENED, TicketStatuses::OPEN],
            true
        );
    }

    /**
     * @return Carbon|null
     */
    public function getRemindDate(): ?Carbon
    {
        return $this->remind_date ? Carbon::parse($this->remind_date) : null;
    }

    /**
     * @param Carbon|null $remind_date
     *
     * @return Tickets
     */
    public function setRemindDate(?Carbon $remind_date): Tickets
    {
        $this->remind_date = $remind_date;

        return $this;
    }

    /**
     * @return Carbon|null
     */
    public function getResolvedAt(): ?Carbon
    {
        return $this->resolved_at;
    }

    public function getResolvedDate(): string
    {
        return $this->resolved_at ?
            Carbon::parse($this->resolved_at)
                ->tz(config('app.timezone_display'))
                ->format(
                    'd.m.Y H:i'
                ) : 'N/A';
    }

    public function getClosedDate(): string
    {
        return $this->closed_at ?
            Carbon::parse($this->closed_at)
                ->tz(config('app.timezone_display'))
                ->format(
                    'd.m.Y H:i'
                ) : 'N/A';
    }

    public function getReopenedDate(): string
    {
        return $this->reopened_at ?
            Carbon::parse($this->reopened_at)
                ->tz(config('app.timezone_display'))
                ->format(
                    'd.m.Y H:i'
                ) : 'N/A';
    }

    public function isExpired(): bool
    {
        return $this->expired;
    }

    /**
     * @param Carbon|null $resolved_at
     *
     * @return Tickets
     */
    public function setResolvedAt(?Carbon $resolved_at): Tickets
    {
        $this->resolved_at = $resolved_at;

        return $this;
    }

    /**
     * @return Carbon|null
     */
    public function getClosedAt(): ?Carbon
    {
        return $this->closed_at;
    }

    /**
     * @param Carbon|null $closed_at
     *
     * @return Tickets
     */
    public function setClosedAt(?Carbon $closed_at): Tickets
    {
        $this->closed_at = $closed_at;

        return $this;
    }

    /**
     * @return Carbon|null
     */
    public function getReopenedAt(): ?Carbon
    {
        return $this->reopened_at;
    }

    /**
     * @param Carbon|null $reopened_at
     *
     * @return Tickets
     */
    public function setReopenedAt(?Carbon $reopened_at): Tickets
    {
        $this->reopened_at = $reopened_at;

        return $this;
    }

    /**
     * @return Carbon|null
     */
    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    /**
     * @return Carbon|null
     */
    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getExpired(): bool
    {
        return $this->expired;
    }

    public function setExpired(bool $expired): Tickets
    {
        $this->expired = $expired;

        return $this;
    }

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function setParentId(int $parent_id): Tickets
    {
        $this->parent_id = $parent_id;

        return $this;
    }

    public function getRecurringDate(): ?Carbon
    {
        return $this->recurring_date;
    }

    public function setRecurringDate(Carbon $recurring_date): Tickets
    {
        $this->recurring_date = $recurring_date;

        return $this;
    }

    public function getRecurringDateAttribute($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }

    private function departmentAuditLogMessage(int $id, string $action): array
    {
        /** @var Departments $department */
        $department = Departments::find($id);

        if ($action === AuditLogEvents::ADDED) {
            $message = 'The department :department_name was added to the ticket with ID: :ticket_id.';
        } elseif ($action === AuditLogEvents::REMOVED) {
            $message = 'The department :department_name was removed from the ticket with ID: :ticket_id.';
        } else {
            $message = 'The department :department_name was :action on the ticket with ID: :ticket_id.';
        }
        $params = ['department_name' => $department->getName(), 'action' => __($action), 'ticket_id' => $this->getId()];

        return [$message, $params];
    }

    private function assignedToAuditLogMessage(int $id, string $action): array
    {
        /** @var Employees $employee */
        $employee = Employees::find($id);

        if ($action === AuditLogEvents::ADDED) {
            $message = ':employee_name was assigned to the ticket with ID: :ticket_id.';
        } elseif ($action === AuditLogEvents::REMOVED) {
            $message = ':employee_name was removed from the ticket with ID: :ticket_id.';
        } else {
            $message = ':employee_name was :action to the ticket with ID: :ticket_id.';
        }

        $params = ['employee_name' => $employee->getFullName(), 'action' => __($action), 'ticket_id' => $this->getId()];

        return [$message, $params];
    }

    private function supervisorAuditLogMessage(?int $originalValue = null, ?int $newValue = null): array
    {
        if ($originalValue === null) {
            return [
                ':employee_name was assigned to the ticket with ID: :ticket_id as supervisor.',
                ['employee_name' => $this->getEmployee($newValue), 'ticket_id' => $this->getId()],
            ];
        } elseif (!empty($newValue) && empty($originalValue)) {
            return [
                'Supervisor changed from :old_employee to :new_employee for the ticket with ID: :ticket_id.',
                [
                    'old_employee' => $this->getEmployee($originalValue),
                    'new_employee' => $this->getEmployee($newValue),
                    'ticket_id' => $this->getId(),
                ],
            ];
        } else {
            return [
                'The supervisor was changed from :original to :new.',
                [
                    'original' => $this->getEmployee($originalValue),
                    'new' => $this->getEmployee($newValue),
                ],
            ];
        }
    }

    private function getFormattedDateTime(mixed $date): ?string
    {
        return $date ? Carbon::parse($date)->tz(config('app.timezone_display'))->format('d.m.Y H:i') : null;
    }

    private function getEmployee(?int $id): ?string
    {
        return $id ? Employees::find($id)?->getFullName() : null;
    }

    /**
     *
     * @return bool
     */
    public function canChangeStatus(): bool
    {
        if (auth()->user()->hasRole('superadmin')) {
            return true;
        }

        /** @var Employees|null $currentEmployee */
        $currentEmployee = app(EmployeesRepository::class)->findByAuthUser();

        if ($currentEmployee instanceof Employees === false) {
            return false;
        }

        return $currentEmployee->getId() === $this->getSupervisorId()
            || $this->assignedTo->contains('id', $currentEmployee->getId());
    }

    public function getAttributeAuditLogMessage(
        string $key,
        mixed $originalValue = null,
        mixed $newValue = null,
    ): array {
        return match ($key) {
            'title' => [
                empty($originalValue)
                    ? "The title was set to ':new'."
                    : "The title was updated from ':original' to ':new'.",
                ['original' => $originalValue, 'new' => $newValue],
            ],
            'description' => [
                empty($originalValue)
                    ? "The description was set to ':new'."
                    : "The description was updated from ':original' to ':new'.",
                ['original' => $originalValue, 'new' => $newValue],
            ],
            'content' => [
                empty($originalValue)
                    ? "The content was set to ':new'."
                    : "The content was updated from ':original' to ':new'.",
                ['original' => $originalValue, 'new' => $newValue],
            ],
            'status' => [
                empty($originalValue)
                    ? "The status was set to ':new'."
                    : "The status was updated from ':original' to ':new'.",
                [
                    'original' => TicketStatuses::getLabel($originalValue),
                    'new' => TicketStatuses::getLabel($newValue),
                ],
            ],
            'priority' => [
                empty($originalValue)
                    ? "The priority was set to ':new'."
                    : "The priority was updated from ':original' to ':new'.",
                [
                    'original' => TicketPriorities::getLabel($originalValue),
                    'new' => TicketPriorities::getLabel($newValue),
                ],
            ],
            'type' => [
                empty($originalValue)
                    ? "The type was set to ':new'."
                    : "The type was updated from ':original' to ':new'.",
                ['original' => TicketTypes::getLabel($originalValue), 'new' => TicketTypes::getLabel($newValue)],
            ],
            'recurrence' => [
                empty($originalValue)
                    ? "The recurrence was set to ':new'."
                    : "The recurrence was updated from ':original' to ':new'.",
                ['original' => $originalValue, 'new' => $newValue],
            ],
            'due_date' => [
                empty($originalValue)
                    ? "The due date was set to ':new'."
                    : "The due date was updated from ':original' to ':new'.",
                [
                    'original' => $this->getFormattedDateTime($originalValue),
                    'new' => $this->getFormattedDateTime($newValue),
                ],
            ],
            'remind_date' => [
                empty($originalValue)
                    ? "The remind date was set to ':new'."
                    : "The remind date was updated from ':original' to ':new'.",
                [
                    'original' => $this->getFormattedDateTime($originalValue),
                    'new' => $this->getFormattedDateTime($newValue),
                ],
            ],
            'resolved_at' => [
                empty($originalValue)
                    ? "The resolved date was set to ':new'."
                    : "The resolved date was updated from ':original' to ':new'.",
                [
                    'original' => $this->getFormattedDateTime($originalValue),
                    'new' => $this->getFormattedDateTime($newValue),
                ],
            ],
            'created_at' => [
                empty($originalValue)
                    ? "The created date was set to ':new'."
                    : "The created date was updated from ':original' to ':new'.",
                [
                    'original' => $this->getFormattedDateTime($originalValue),
                    'new' => $this->getFormattedDateTime($newValue),
                ],
            ],
            'closed_at' => [
                empty($originalValue)
                    ? "The closed date was set to ':new'."
                    : "The closed date was updated from ':original' to ':new'.",
                [
                    'original' => $this->getFormattedDateTime($originalValue),
                    'wnew' => $this->getFormattedDateTime($newValue),
                ],
            ],
            'reopened_at' => [
                empty($originalValue)
                    ? "The reopened date was set to ':new'."
                    : "The reopened date was updated from ':original' to ':new'.",
                [
                    'original' => $this->getFormattedDateTime($originalValue),
                    'new' => $this->getFormattedDateTime($newValue),
                ],
            ],
            'supervisor_id' => $this->supervisorAuditLogMessage($originalValue, $newValue),
            default => [
                empty($originalValue)
                    ? "The :key was set to ':new'."
                    : "The :key was updated from ':original' to ':new'.",
                ['key' => $key, 'original' => $originalValue, 'new' => $newValue],
            ],
        };
    }

    public function getRelationAuditLogMessage(string $relation, int $id, string $action): array
    {
        $relationName = ucfirst($relation);

        return match ($relation) {
            'departments' => $this->departmentAuditLogMessage($id, $action),
            'assignedTo' => $this->assignedToAuditLogMessage($id, $action),
            'attachments' => ['The attachment with ID :id was :action.', ['id' => $id, 'action' => __($action)]],
            'comments' => ['The comment with ID :id was :action.', ['id' => $id, 'action' => __($action)]],
            default => [
                'The :relationName with ID :id was :action.',
                ['relationName' => __($relationName), 'id' => $id, 'action' => __($action)],
            ],
        };
    }

    public function isRecurring(): bool
    {
        return $this->getType() == TicketTypes::RECURRING;
    }

    public function isParent(): bool
    {
        return $this->getParentId() === null && $this->getType() === TicketTypes::RECURRING;
    }
}
