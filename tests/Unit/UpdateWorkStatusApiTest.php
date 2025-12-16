<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\OrderTypes;
use App\Enums\OrderWorkStatuses;
use App\Models\Clients;
use App\Models\ClientBranches;
use App\Models\Companies;
use App\Models\Orders;
use App\Models\User;
use App\Models\VisitsSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UpdateWorkStatusApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        Sanctum::actingAs($user);
    }

    /** @test */
    public function it_can_update_work_status(): void
    {
        $order = $this->createRegularOrder(OrderWorkStatuses::PLANNED);

        $response = $this->putJson("/api/v1/orders/work-status/{$order->getId()}", [
            'work_status' => OrderWorkStatuses::PARTIALLY_DONE,
        ]);

        $response->assertStatus(200);
        $order->refresh();
        static::assertEquals(OrderWorkStatuses::PARTIALLY_DONE, $order->getWorkStatus());

        $response = $this->putJson("/api/v1/orders/work-status/{$order->getId()}", [
            'work_status' => OrderWorkStatuses::DONE,
        ]);

        $response->assertStatus(200);
        $order->refresh();
        static::assertEquals(OrderWorkStatuses::DONE, $order->getWorkStatus());

        $customStatus = 'custom_status_value';
        $response = $this->putJson("/api/v1/orders/work-status/{$order->getId()}", [
            'work_status' => $customStatus,
        ]);

        $response->assertStatus(200);
        $order->refresh();
        static::assertEquals($customStatus, $order->getWorkStatus());
    }

    /** @test */
    public function it_updates_visit_dates_for_regular_orders(): void
    {
        $order1 = $this->createRegularOrder(OrderWorkStatuses::PLANNED);
        $futureVisit1 = VisitsSchedule::factory()->create(
            [
                'date' => now()->addDays(5)->format('Y-m-d'),
            ]
        );
        $order1->visits()->attach($futureVisit1->getId());

        $response = $this->putJson("/api/v1/orders/work-status/{$order1->getId()}", [
            'work_status' => OrderWorkStatuses::PARTIALLY_DONE,
        ]);

        $response->assertStatus(200);
        $futureVisit1->refresh();
        static::assertEquals(now()->format('Y-m-d'), substr($futureVisit1->date, 0, 10));

        $order2 = $this->createRegularOrder(OrderWorkStatuses::PLANNED);
        $futureVisit2 = VisitsSchedule::factory()->create(
            [
                'date' => now()->addDays(3)->format('Y-m-d'),
            ]
        );
        $order2->visits()->attach($futureVisit2->getId());

        $response = $this->putJson("/api/v1/orders/work-status/{$order2->getId()}", [
            'work_status' => OrderWorkStatuses::DONE,
        ]);

        $response->assertStatus(200);
        $futureVisit2->refresh();
        static::assertEquals(now()->format('Y-m-d'), substr($futureVisit2->date, 0, 10));
    }

    /** @test */
    public function it_does_not_update_visit_dates_for_cumulative_orders_and_other_statuses(): void
    {
        $cumulativeOrder = $this->createCumulativeOrder(OrderWorkStatuses::PLANNED);
        $originalDate = now()->addDays(3)->format('Y-m-d');
        $futureVisit1 = VisitsSchedule::factory()->create(['date' => $originalDate]);
        $cumulativeOrder->visits()->attach($futureVisit1->getId());

        $response = $this->putJson("/api/v1/orders/work-status/{$cumulativeOrder->getId()}", [
            'work_status' => OrderWorkStatuses::PARTIALLY_DONE,
        ]);

        $response->assertStatus(200);
        $futureVisit1->refresh();
        static::assertEquals($originalDate, substr($futureVisit1->date, 0, 10));

        $regularOrder = $this->createRegularOrder(OrderWorkStatuses::PLANNED);
        $originalDate2 = now()->addDays(4)->format('Y-m-d');
        $futureVisit2 = VisitsSchedule::factory()->create(['date' => $originalDate2]);
        $regularOrder->visits()->attach($futureVisit2->getId());

        $response = $this->putJson("/api/v1/orders/work-status/{$regularOrder->getId()}", [
            'work_status' => OrderWorkStatuses::IN_PROGRESS,
        ]);

        $response->assertStatus(200);
        $futureVisit2->refresh();
        static::assertEquals($originalDate2, substr($futureVisit2->date, 0, 10));
    }

    /** @test */
    public function it_updates_only_future_visits_and_selects_earliest(): void
    {
        $order = $this->createRegularOrder(OrderWorkStatuses::PLANNED);

        $pastDate = now()->subDays(2)->format('Y-m-d');
        $pastVisit = VisitsSchedule::factory()->create(['date' => $pastDate]);
        $order->visits()->attach($pastVisit->getId());

        $futureVisit1 = VisitsSchedule::factory()->create(
            [
                'date' => now()->addDays(5)->format('Y-m-d'),
            ]
        );
        $futureVisit2 = VisitsSchedule::factory()->create(
            [
                'date' => now()->addDays(2)->format('Y-m-d'),
            ]
        );
        $futureVisit3 = VisitsSchedule::factory()->create(
            [
                'date' => now()->addDays(7)->format('Y-m-d'),
            ]
        );

        $order->visits()->attach([$futureVisit1->getId(), $futureVisit2->getId(), $futureVisit3->getId()]);

        $response = $this->putJson("/api/v1/orders/work-status/{$order->getId()}", [
            'work_status' => OrderWorkStatuses::PARTIALLY_DONE,
        ]);

        $response->assertStatus(200);

        $pastVisit->refresh();
        $futureVisit1->refresh();
        $futureVisit2->refresh();
        $futureVisit3->refresh();

        static::assertEquals($pastDate, substr($pastVisit->date, 0, 10));

        static::assertEquals(now()->format('Y-m-d'), substr($futureVisit2->date, 0, 10));

        static::assertEquals(now()->addDays(5)->format('Y-m-d'), substr($futureVisit1->date, 0, 10));
        static::assertEquals(now()->addDays(7)->format('Y-m-d'), substr($futureVisit3->date, 0, 10));
    }

    /** @test */
    public function it_creates_additional_visits_for_regular_orders_only(): void
    {
        $regularOrder = $this->createRegularOrder(OrderWorkStatuses::PARTIALLY_DONE);
        $existingVisit1 = VisitsSchedule::factory()->create();
        $regularOrder->visits()->attach($existingVisit1->getId());
        $initialCount1 = $regularOrder->visits()->count();

        $response = $this->putJson("/api/v1/orders/work-status/{$regularOrder->getId()}", [
            'work_status' => OrderWorkStatuses::DONE,
        ]);

        $response->assertStatus(200);
        $regularOrder->refresh();
        static::assertEquals($initialCount1 + 1, $regularOrder->visits()->count());

        $cumulativeOrder = $this->createCumulativeOrder(OrderWorkStatuses::PARTIALLY_DONE);
        $existingVisit2 = VisitsSchedule::factory()->create();
        $cumulativeOrder->visits()->attach($existingVisit2->getId());
        $initialCount2 = $cumulativeOrder->visits()->count();

        $response = $this->putJson("/api/v1/orders/work-status/{$cumulativeOrder->getId()}", [
            'work_status' => OrderWorkStatuses::DONE,
        ]);

        $response->assertStatus(200);
        $cumulativeOrder->refresh();
        static::assertEquals($initialCount2, $cumulativeOrder->visits()->count());
    }

    /** @test */
    public function it_handles_edge_cases_for_additional_visits(): void
    {
        $order1 = $this->createRegularOrder(OrderWorkStatuses::PARTIALLY_DONE);
        $todayVisit = VisitsSchedule::factory()->create(['date' => now()->format('Y-m-d')]);
        $order1->visits()->attach($todayVisit->getId());
        $initialCount1 = $order1->visits()->count();

        $response = $this->putJson("/api/v1/orders/work-status/{$order1->getId()}", [
            'work_status' => OrderWorkStatuses::DONE,
        ]);

        $response->assertStatus(200);
        $order1->refresh();
        static::assertEquals($initialCount1, $order1->visits()->count());

        $order2 = $this->createRegularOrder(OrderWorkStatuses::PLANNED);
        $existingVisit = VisitsSchedule::factory()->create();
        $order2->visits()->attach($existingVisit->getId());
        $initialCount2 = $order2->visits()->count();

        $response = $this->putJson("/api/v1/orders/work-status/{$order2->getId()}", [
            'work_status' => OrderWorkStatuses::DONE,
        ]);

        $response->assertStatus(200);
        $order2->refresh();
        static::assertEquals($initialCount2, $order2->visits()->count());

        $order3 = $this->createRegularOrder(OrderWorkStatuses::PARTIALLY_DONE);

        $response = $this->putJson("/api/v1/orders/work-status/{$order3->getId()}", [
            'work_status' => OrderWorkStatuses::DONE,
        ]);

        $response->assertStatus(200);
        $order3->refresh();
        static::assertEquals(0, $order3->visits()->count());
    }

    private function createRegularOrder(string $workStatus): Orders
    {
        $company = Companies::factory()->create();
        $client = Clients::factory()->create();
        $branch = ClientBranches::factory()->create(['client_id' => $client->getId()]);

        return Orders::factory()->create(
            [
                'work_status' => $workStatus,
                'type' => OrderTypes::REGULAR,
                'company_id' => $company->getId(),
                'client_branch_id' => $branch->getId(),
                'until_date' => now()->format('Y-m-d'),
            ]
        );
    }

    private function createCumulativeOrder(string $workStatus): Orders
    {
        $company = Companies::factory()->create();
        $client = Clients::factory()->create();
        $branch = ClientBranches::factory()->create(['client_id' => $client->getId()]);

        return Orders::factory()->create(
            [
                'work_status' => $workStatus,
                'type' => OrderTypes::CUMULATIVE,
                'company_id' => $company->getId(),
                'client_branch_id' => $branch->getId(),
                'until_date' => now()->format('Y-m-d'),
            ]
        );
    }
}