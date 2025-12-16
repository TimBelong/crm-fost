<?php

namespace App\Http\Resources;

use App\Http\Resources\PlanningSystem\ShiftResource;
use App\Models\ClientBranches;
use App\Models\Orders;
use App\Models\Shift;
use App\Models\VisitsSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class UserAuthResource extends JsonResource
{
    protected ?ClientBranches $branch = null;
    /**
     * @var Collection|VisitsSchedule[]
     */
    protected Collection|array|null $visits = null;
    /**
     * @var Collection|Orders[]
     */
    protected Collection|array|null $orders = null;
    protected ?Shift $shift = null;
    protected ?string $token = null;
    protected array $roles = [];
    protected array $permissions = [];

    public function toArray(Request $request): array
    {
        $result = [];

        if ($this->orders?->count() > 0) {
            $result['orders'] = $this->orders->map(
                function (Orders $order) {
                    return [
                        'id' => $order->getId(),
                        'number' => $order->getOrderNumber(),
                        'photos' => [
                            'before' => $order->visitFilesBeforeUrls(),
                            'after' => $order->visitFilesAfterUrls(),
                        ],
                        'reports' => $order->reportsUrls(),
                    ];
                }
            );
        }

        if ($this->visits?->count() > 0) {
            $result['visits'] = $this->visits->map(
                function (VisitsSchedule $visit) {
                    return [
                        'id' => $visit->getId(),
                        'branch_id' => $visit->clientBranch?->getId(),
                        'branch_name' => $visit->clientBranch?->getLabel(),
                        'start_datetime' => $visit->getWorkStartDatetime(),
                        'end_datetime' => $visit->getWorkEndDatetime(),
                        'orders' => $visit->activeOrdersWithParent()->map(
                            function (Orders $order) {
                                return [
                                    'id' => $order->getId(),
                                    'number' => $order->getOrderNumber(),
                                    'photos' => [
                                        'before' => $order->visitFilesBeforeUrls(),
                                        'after' => $order->visitFilesAfterUrls(),
                                    ],
                                    'reports' => $order->reportsUrls(),
                                ];
                            }
                        ),
                    ];
                }
            );
        }

        if (!empty($this->roles)) {
            $result['roles'] = $this->roles;
        }

        if (!empty($this->permissions)) {
            $result['permissions'] = $this->permissions;
        }

        if (!empty($this->shift)) {
            $result['shift'] = new ShiftResource($this->shift);
        }

        $result['user'] = [
            'first_name' => $this->resource?->getFirstName(),
            'last_name' => $this->resource?->getLastName(),
            'email' => $this->resource?->getEmail(),
            'phone' => $this->resource?->getPhone()
        ];
        $result['token'] = $this->token;

        return $result;
    }

    public function withVisits(array|Collection $visits): self
    {
        $this->visits = $visits;

        return $this;
    }

    public function withToken(string $token): self
    {
        $this->token = $token;

        return $this;
    }

    public function withOrders(Collection $orders): self
    {
        $this->orders = $orders;

        return $this;
    }

    public function withRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    public function withPermissions(array $permissions): self
    {
        $this->permissions = $permissions;

        return $this;
    }

    public function getShift(): ?Shift
    {
        return $this->shift;
    }

    public function withShift(?Shift $shift = null): self
    {
        $this->shift = $shift;

        return $this;
    }
}
