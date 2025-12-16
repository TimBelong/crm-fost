<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\NotificationsStatuses;
use App\Enums\NotificationTypes;
use App\Models\Notifications;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class NotificationsRepository extends AbstractRepository
{
    public function insert(
        string $type,
        string $contactType,
        ?string $contact = null,
        ?string $content = null,
        ?int $user = null,
        ?Carbon $remindDate = null,
        ?int $clientId = null,
        ?int $orderId = null,
        ?int $visitId = null,
        ?int $ticketId = null,
        ?int $employeeId = null,
        ?int $supervisorId = null,
        ?int $commentId = null,
    ): ?Notifications {
        try {
            $notification = new Notifications();
            $notification->setContact($contact);
            $notification->setType($type);
            $notification->setStatus(NotificationsStatuses::NEW);
            $notification->setContent($content);
            $notification->setContactType($contactType);
            $notification->setUser($user);
            $notification->setRemindDate($remindDate);
            $notification->setClientId($clientId);
            $notification->setOrderId($orderId);
            $notification->setVisitId($visitId);
            $notification->setTicketId($ticketId);
            $notification->setEmployeeId($employeeId);
            $notification->setSupervisorId($supervisorId);
            $notification->setCommentId($commentId);

            $notification->save();

            return $notification;
        } catch (Throwable $e) {
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        }

        return null;
    }

    /**
     * @param int    $ticketId
     * @param int    $employeeId
     * @param string $notificationType
     *
     * @return Model|Notifications|null
     */
    public function findByTicketAndEmployee(int $ticketId, int $employeeId, string $notificationType): ?Notifications
    {
        return Notifications::query()
            ->where('ticket_id', '=', $ticketId)
            ->where('employee_id', '=', $employeeId)
            ->where('type', '=', $notificationType)
            ->first();
    }

    public function findReminder(int $ticketId, int $employeeId, string $type): ?Notifications
    {
        return Notifications::where('ticket_id', $ticketId)
            ->where('type', $type)
            ->where('employee_id', $employeeId)
            ->first();
    }

    public function findReminwders(): Collection|array
    {
        return Notifications::query()
            ->where('type', '=', NotificationTypes::TASK_REMINDER)
            ->where('remind_date', '>=', Carbon::now()->startOfDay())
            ->where('remind_date', '<=', Carbon::now()->endOfDay())
            ->where('status', '=', NotificationsStatuses::NEW)
            ->get();
    }

    public function findByFilters(
        string $type,
        string $contactType,
        ?string $contact = null,
        ?int $userId = null,
        ?int $clientId = null,
        ?int $visitId = null,
        ?int $ticketId = null,
        ?int $employeeId = null,
        ?int $supervisorId = null,
    ): Notifications|Model|null {
        $query = Notifications::query();

        $query->where('type', $type);
        $query->where('contact_type', $contactType);

        if (!empty($contact)) {
            $query->where('contact', $contact);
        }

        if (!empty($userId)) {
            $query->where('user', $userId);
        }

        if (!empty($clientId)) {
            $query->where('client_id', $clientId);
        }

        if (!empty($visitId)) {
            $query->where('visit_id', $visitId);
        }

        if (!empty($ticketId)) {
            $query->where('ticket_id', $ticketId);
        }

        if (!empty($employeeId)) {
            $query->where('employee_id', $employeeId);
        }

        if (!empty($supervisorId)) {
            $query->where('supervisor_id', $supervisorId);
        }

        return $query->first();
    }

    public function all(): Collection|array
    {
        return Notifications::all();
    }

    public function find($id): Collection|array|null|Model
    {
        return Notifications::find($id);
    }

    public function create($attributes): Model
    {
        return Notifications::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Notifications::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Notifications::find($id)->delete();
    }
}
