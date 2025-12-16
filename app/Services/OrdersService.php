<?php

declare(strict_types=1);

namespace App\Services;

use App\DataObjects\OrdersStatsDto;
use App\Enums\ContactTypes;
use App\Enums\NotificationTypes;
use App\Enums\OrderStatuses;
use App\Enums\OrderTypes;
use App\Enums\VisitStatuses;
use App\Enums\VisitTypes;
use App\Exceptions\Services\NotExistsServiceException;
use App\Models\Files;
use App\Models\Materials;
use App\Models\OrderHasMaterials;
use App\Models\OrderHasVisits;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\FilesRepository;
use App\Repositories\MaterialsRepository;
use App\Repositories\NotificationsRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Sentry;
use Throwable;

class OrdersService
{
    public function __construct(
        protected OrdersRepository $ordersRepository,
        protected MaterialsRepository $materialsRepository,
        protected ClientBranchesRepository $clientBranchesRepository,
        protected FilesService $filesService,
        protected FilesRepository $filesRepository,
        protected VisitsScheduleRepository $visitsScheduleRepository
    ) {
    }

    public function ordersStats(?int $companyId = null, ?Carbon $dateFrom = null, ?Carbon $dateTo = null): OrdersStatsDto
    {
        return new OrdersStatsDto(
            totalOrders: $this->ordersRepository->count(companyId: $companyId, dateFrom: $dateFrom, dateTo: $dateTo),
            cumulativeOrders: $this->ordersRepository->count(
                type: OrderTypes::CUMULATIVE,
                companyId: $companyId,
                dateFrom: $dateFrom,
                dateTo: $dateTo
            ),
            regularOrders: $this->ordersRepository->count(
                type: OrderTypes::REGULAR,
                companyId: $companyId,
                dateFrom: $dateFrom,
                dateTo: $dateTo
            ),
            cumulativeOrdersDone: $this->ordersRepository->count(
                type: OrderTypes::CUMULATIVE,
                statuses: [OrderStatuses::DONE],
                companyId: $companyId,
                dateFrom: $dateFrom,
                dateTo: $dateTo
            ),
            regularOrdersDone: $this->ordersRepository->count(
                type: OrderTypes::REGULAR,
                statuses: [OrderStatuses::DONE],
                companyId: $companyId,
                dateFrom: $dateFrom,
                dateTo: $dateTo
            ),
            ordersWithoutDoneStatus: $this->ordersRepository->count(
                statuses: [
                    OrderStatuses::MOVED,
                    OrderStatuses::IN_PROGRESS,
                ],
                companyId: $companyId,
                dateFrom: $dateFrom,
                dateTo: $dateTo
            ),
            ordersWithoutClientNotificationEmail: $this->ordersRepository->countOrdersWithoutNotificationMail(),
            ordersWorkNotDone: $this->ordersRepository->countWorkStatusNotDone($companyId, $dateFrom, $dateTo)
        );
    }

    public function updateWorkStatus(Orders $order, string $workStatus): Orders
    {
        $notificationMails = config('notifications.admin_mails', ['buga1234@gmail.com']);
        $currentWorkStatus = $order->getWorkStatus();

        if ($order->getType() === OrderTypes::REGULAR) {
            $this->processOrderVisits($order, $workStatus);
        }

        $order = $this->ordersRepository->updateWorkStatus($order->getId(), $workStatus);

        if ($currentWorkStatus !== $workStatus) {
            /** @var NotificationsRepository $notificationsRepository */
            $notificationsRepository = app(NotificationsRepository::class);
            if ($order->getClientNotificationMail() !== null) {
                $notificationMails[] = $order->getClientNotificationMail();
            }

            foreach ($notificationMails as $mail) {
                $notificationsRepository->insert(
                    type: NotificationTypes::WORK_STATUS_CHANGED,
                    contactType: ContactTypes::EMAIL,
                    contact: $mail,
                    clientId: $order->branch->client->getId(),
                    orderId: $order->getId(),
                );
            }
        }

        return $order;
    }

    public function updateOrderType(Orders $order, string $newOrderType): array
    {
        Db::beginTransaction();

        try {
            foreach ($order->visits as $visit) {
                $order->visits()->detach([$visit->getId()]);
                if ($visit->activeOrdersWithParent()->count() <= 0 && $visit->getType() !== VisitTypes::CUMULATIVE) {
                    $visit->delete();
                }
            }

            $visit = $this->visitsScheduleRepository->findByDate(
                $order->getClientBranchId(),
                $order->getUntilDate(),
                VisitTypes::typeByOrder($newOrderType)
            );

            if ($visit instanceof VisitsSchedule === false) {
                $params = [
                    'client_branch_id' => $order->getClientBranchId(),
                    'date' => $order->getUntilDate()->format('Y-m-d'),
                    'status' => VisitStatuses::NEW ,
                    'work_start_datetime' => null,
                    'work_end_datetime' => null,
                    'type' => VisitTypes::typeByOrder($newOrderType),
                ];

                $visit = $this->visitsScheduleRepository->create($params);
            }

            $order->setType($newOrderType);
            $order->save();

            DB::commit();

            return [
                [
                    'id' => $visit->getId(),
                    'text' => $visit->getDate(),
                ],
            ];
        } catch (Throwable $exception) {
            DB::rollBack();
            Sentry::captureException($exception);
        }

        return [];
    }

    private function createAdditionalVisit(Orders $order, Carbon $date): VisitsSchedule
    {
        $orderVisit = $this->visitsScheduleRepository->create(
            [
                'client_branch_id' => $order->branch->getId(),
                'employee_id' => Auth::user()->employee?->getId(),
                'type' => VisitTypes::typeByOrder($order->getType()),
                'date' => $date->format('Y-m-d'),
                'status' => VisitStatuses::NEW ,
            ]
        );

        $this->visitsScheduleRepository->addOrder($orderVisit->getId(), $order->getId());

        return $orderVisit;
    }

    private function orderDone(Orders $order): ?bool
    {
        $orderVisit = $order->visits()->where('date', '=', $order->getUntilDate())->first();

        if ($orderVisit instanceof VisitsSchedule === false) {
            $orderVisit = $this->createAdditionalVisit($order, now());
        }

        $orderVisit->update(
            [
                'date' => now()->format('Y-m-d'),
            ]
        );

        return true;
    }

    private function orderPartiallyDone(Orders $order): ?bool
    {
        try {
            $this->orderDone($order);
            $this->createAdditionalVisit($order, $order->getUntilDate());

            return true;
        } catch (Throwable $exception) {
            Sentry::captureException($exception);
        }

        return false;
    }

    private function processOrderVisits(Orders $order, string $workStatus): ?bool
    {
        if ($order->getWorkStatus() !== $workStatus) {
            return match ($workStatus) {
                OrderStatuses::PARTIALLY_DONE => $this->orderPartiallyDone($order),
                OrderStatuses::DONE => $this->orderDone($order),
            };
        }

        return false;
    }

    /**
     * @throws Throwable
     */
    public function createOrder(
        array $orderParams,
        array|Collection|null $attachments = null,
        ?array $visitsId = null,
        $file = null,
        $cancelFile = null
    ): Orders {
        DB::beginTransaction();

        try {
            /** @var Orders $order */
            $order = Orders::create($orderParams);
            $order->setOrder(Arr::get($orderParams, 'row_order'));
            $order->save();

            $this->filesRepository->attachFileToModel($file, $order->getId(), Orders::class);
            $this->filesRepository->attachFileToModel($cancelFile, $order->getId(), Orders::class);

            if (!empty($attachments)) {
                foreach ($attachments as $attachment) {
                    $this->filesRepository->attachFileToModel($attachment, $order->getId(), Orders::class);
                }
            }

            $visitType = match ($order->getType()) {
                OrderTypes::ACCIDENT => VisitTypes::ACCIDENT,
                OrderTypes::CUMULATIVE => VisitTypes::CUMULATIVE,
                OrderTypes::REGULAR => VisitTypes::REGULAR,
                default => null
            };

            $visit = null;

            if ($visitType === VisitTypes::CUMULATIVE) {
                $visit = VisitsSchedule::query()
                    ->where('visits_schedule.client_branch_id', '=', $orderParams['client_branch_id'])
                    ->where('visits_schedule.type', '=', $visitType)
                    ->where('visits_schedule.date', '=', $orderParams['until_date'])->first();
            }

            if ($visit instanceof VisitsSchedule === false && $order->getType() !== OrderTypes::WAREHOUSE) {
                $visit = new VisitsSchedule();
                $visit->setClientBranchId($orderParams['client_branch_id']);
                $visit->setDate($orderParams['until_date']);
                $visit->setStatus(VisitStatuses::NEW);
            }

            if ($visit instanceof VisitsSchedule) {
                $visit->setType($visitType);
                $visit->save();
                $visitsId = selectItems($visit->getId(), $visit->getDate(), $visitsId ?? []);
            }

            if (!empty($visitsId)) {
                foreach ($visitsId as $visitData) {
                    $orderHasVisits = new OrderHasVisits();
                    $orderHasVisits->setOrderId($order->getId());
                    $orderHasVisits->setVisitId(Arr::get($visitData, 'id'));
                    $orderHasVisits->save();
                }
            }

            $order->save();

            DB::commit();

            return $order;
        } catch (Throwable $e) {
            DB::rollBack();
            Sentry::captureException($e);
            throw $e;
        }
    }

    public function updateOrder(
        Orders $order,
        array $orderParams,
        ?array $visitsId = null,
        Files $file = null,
        Files $cancelFile = null,
        ?array $materialsId = []
    ): Orders {
        $order->setOrder($orderParams['row_order'] ?? null);
        $order->setClientNotificationMail(Arr::get($orderParams, 'client_notification_mail'));
        $workStatus = Arr::get($orderParams, 'work_status');
        $orderStatus = Arr::get($orderParams, 'status');
        $orderType = Arr::get($orderParams, 'type');

        /** @var OrdersService $orderService */
        $orderService = app(OrdersService::class);

        if ($order->isWorkStatusChanged($workStatus)) {
            $orderService->updateWorkStatus(
                order: $order,
                workStatus: $workStatus,
            );
        }

        if ($order->isTypeChanged($orderType)) {
            $result = $orderService->updateOrderType(
                order: $order,
                newOrderType: $orderType,
            );

            $visitsId = !empty($result) ? $result : $visitsId;
        }

        if ($order->isStatusChanged($orderStatus)) {
            if ($order->visits()->count() <= 1) {
                if ($order->getStatus() !== OrderStatuses::CANCELED && $orderStatus === OrderStatuses::CANCELED) {
                    $orderVisit = $order->visits()->first();
                    /** @var VisitsSchedule $orderVisit */
                    if ($orderVisit->isNonSchedule()) {
                        $order->visits()->first()->delete();
                    }
                } elseif ($order->getStatus() === OrderStatuses::CANCELED && $orderStatus !== OrderStatuses::CANCELED) {
                    // If the order is being reactivated, we need to ensure that the visits are still valid
                    $order->visits()->withTrashed()->first()->restore();
                }
            }
        }

        $order->update($orderParams);

        $this->filesRepository->attachFileToModel($file, $order->getId(), Orders::class);
        $this->filesRepository->attachFileToModel($cancelFile, $order->getId(), Orders::class);

        if (!empty($visitsId)) {
            $order->visits()->sync(Arr::pluck($visitsId, 'id'));
        } else {
            $order->visits()->detach();
        }

        if (!empty($materialsId)) {
            $order->materials()->sync(Arr::pluck($materialsId, 'id'));
        } else {
            $order->materials()->detach();
        }

        return $order;
    }

    public function addMaterial(
        int $orderId,
        int $materialId,
        ?float $quantity = 1.0,
        ?string $note = null
    ): Orders {
        $order = $this->ordersRepository->find($orderId);

        if ($order instanceof Orders === false) {
            throw new NotExistsServiceException('Order not found');
        }

        $material = $this->materialsRepository->find($materialId);

        if ($material instanceof Materials === false) {
            throw new NotExistsServiceException('Material not found');
        }

        $order->materials()->attach(
            $materialId,
            [
                'qty' => $quantity,
                'size' => $material->getPackageSize(),
                'note' => $note,
            ]
        );

        $order->refresh();

        return $order;
    }

    public function removeMaterial(int $orderId, int $pivotId): Orders
    {
        $order = $this->ordersRepository->find($orderId);

        if ($order instanceof Orders === false) {
            throw new NotExistsServiceException('Order not found');
        }

        $material = $this->materialsRepository->findPivot($pivotId);

        if ($material instanceof OrderHasMaterials === false) {
            throw new NotExistsServiceException('Material not found');
        }

        $material->delete();
        $order->refresh();

        return $order;
    }
}