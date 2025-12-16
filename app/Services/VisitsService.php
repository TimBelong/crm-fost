<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ContactTypes;
use App\Enums\NotificationTypes;
use App\Models\Clients;
use App\Models\Orders;
use App\Models\Shift;
use App\Models\VisitsSchedule;
use App\Repositories\NotificationsRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\ShiftAttendanceRepository;
use App\Repositories\ShiftRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Throwable;
use App\Enums\OrderStatuses;

class VisitsService
{
    private NotificationsRepository $notificationRepository;
    private VisitsScheduleRepository $visitsScheduleRepository;
    private ShiftRepository $shiftRepository;
    private ShiftAttendanceRepository $shiftAttendanceRepository;
    private OrdersRepository $ordersRepository;
    public Clients $clients;

    public function __construct(
        NotificationsRepository $notificationRepository,
        VisitsScheduleRepository $visitsScheduleRepository,
        ShiftRepository $shiftRepository,
        ShiftAttendanceRepository $shiftAttendanceRepository,
        OrdersRepository $ordersRepository
    ) {
        $this->notificationRepository = $notificationRepository;
        $this->visitsScheduleRepository = $visitsScheduleRepository;
        $this->shiftRepository = $shiftRepository;
        $this->shiftAttendanceRepository = $shiftAttendanceRepository;
        $this->ordersRepository = $ordersRepository;
    }

    public function handleScheduleUpdate(VisitsSchedule $visitsSchedule): void
    {
        $clientSettings = $visitsSchedule->clientBranch->client->settings;
        $contactTypes = [];
        $notificationType = null;
        $content = null;
        $contact = null;

        if ($clientSettings?->isNotifiable() === false) {
            return;
        }

        if ($visitsSchedule->isDirty('work_start_datetime')) {
            $notificationType = NotificationTypes::WORK_STARTED;
            $content = __('Work started at :date', [
                'date' => $visitsSchedule->getWorkStartDatetime()
                    ?->tz(config('app.timezone_display'))
                    ?->format('d.m.Y H:i'),
            ]);
        }

        if ($visitsSchedule->isDirty('work_end_datetime')) {
            $notificationType = NotificationTypes::WORK_FINISHED;
            $content = __('Work finished at :date', [
                'date' => $visitsSchedule->getWorkEndDatetime()
                    ?->tz(config('app.timezone_display'))
                    ?->format('d.m.Y H:i'),
            ]);
        }

        if ($notificationType === null || $content === null) {
            return;
        }

        if ($clientSettings->getPushNotifications() === 1) {
            $contactTypes[] = ContactTypes::PUSH;
        }

        if ($clientSettings->getEmailNotifications() === 1) {
            $contactTypes[] = ContactTypes::EMAIL;
            $contact = $visitsSchedule->clientBranch->client->settings->getEmail();
        }

        if ($clientSettings->getSmsNotifications() === 1) {
            $contactTypes[] = ContactTypes::SMS;
            $contact = $visitsSchedule->clientBranch->client->settings->getPhone();
        }

        if (empty($contactTypes)) {
            return;
        }

        $this->notificationRepository->insert(
            type: $notificationType,
            contactType: implode(',', $contactTypes),
            contact: $contact,
            content: $content,
            user: Auth::user()?->getId(),
            clientId: $visitsSchedule->clientBranch->client->getId(),
            visitId: $visitsSchedule->getId()
        );
    }

    public function create(
        int $branch_id,
        ?string $visit_type = null,
        ?int $employee_id = null,
        ?Carbon $date = null,
    ): ?VisitsSchedule {
        try {
            $visit = new VisitsSchedule();
            $visit->setClientBranchId($branch_id);
            $visit->setEmployeeId($employee_id);
            $visit->setType($visit_type);
            $visit->setDate($date ? Carbon::parse($date)->format('Y-m-d H:i:s') : Carbon::now()->format('Y-m-d H:i:s'));

            $visit->save();

            return $visit;
        } catch (Throwable $e) {
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        }

        return null;
    }

    public function syncShiftWithVisit(?int $visitId = null): void
    {
        $visit = $this->visitsScheduleRepository->find($visitId);
        if ($visit instanceof VisitsSchedule) {
            $shift = $visit->shifts()->first();
            if ($shift instanceof Shift) {
                $oldEmployeeId = $shift->getSupervisorId();
                $this->shiftRepository->update($shift->getId(), ['supervisor_id' => $visit->getEmployeeId()]);
                $shiftAttendance = $this->shiftAttendanceRepository->findByEmployeeId($oldEmployeeId);
                if ($shiftAttendance) {
                    $this->shiftAttendanceRepository->update($shiftAttendance->getId(), ['employee_id' => $visit->getEmployeeId()]);
                }
            }
//            else {
//                if ( $visit->getEmployeeId() !== null) {
//                    $shift = $this->shiftRepository->create(
//                        [
//                            'date' => $visit->getDate(),
//                            'supervisor_id' => $visit->getEmployeeId(),
//                        ]
//                    );
//                    $this->shiftAttendanceRepository->create(
//                        [
//                            'shift_id' => $shift->getId(),
//                            'employee_id' => $visit->getEmployeeId(),
//                        ]
//                    );
//                    $visit->shifts()->sync([$shift->getId()]);
//                }
//            }
        }
    }

    public function createOrderFromVisit(VisitsSchedule $visit): ?Orders
    {
        try {
            $order = $this->ordersRepository->create(
                [
                    'until_date' => $visit->getDate(),
                    'client_branch_id' => $visit->getClientBranchId(),
                    'company_id' => $visit->clientBranch->getCompanyId(),
                    'type' => $visit->getType(),
                    'status' => OrderStatuses::IN_PROGRESS,
                    'internal_number' => generateOrderInternalNumber($visit->getDate()),
                ]
            );

            $visit->orders()->sync([$order->getId()]);
            return $order;
        } catch (\Throwable $e) {
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }

            return null;
        }
    }
}
