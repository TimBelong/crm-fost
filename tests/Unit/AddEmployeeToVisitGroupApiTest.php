<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Employees;
use App\Models\User;
use App\Models\VisitAttendance;
use App\Models\VisitGroups;
use App\Models\VisitsSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AddEmployeeToVisitGroupApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        Sanctum::actingAs($user);
    }

    /** @test */
    public function it_can_add_employee_to_group(): void
    {
        /** @var VisitsSchedule $visitSchedule */
        $visitSchedule = VisitsSchedule::factory()->create();

        /** @var VisitGroups $group */
        $group = VisitGroups::factory()->create(
            [
                'visit_id' => $visitSchedule->getId(),
            ]
        );

        /** @var Employees $employee */
        $employee = Employees::factory()->create();

        $response = $this->postJson("/api/v1/planning/groups/{$group->getId()}/employee/add/{$employee->getId()}");

        $response->assertStatus(200);

        $response->assertJson(
            [
                'status' => 'OK',
                'code' => 200,
            ]
        );

        static::assertDatabaseHas('visit_attendance', [
            'visit_group_id' => $group->getId(),
            'employee_id' => $employee->getId(),
        ]);
    }

    /** @test */
    public function it_returns_404_when_group_not_found()
    {
        /** @var Employees $employee */
        $employee = Employees::factory()->create();
        $nonExistentGroupId = 9999;

        $response = $this->postJson("/api/v1/planning/groups/$nonExistentGroupId/employee/add/{$employee->getId()}");

        $response->assertStatus(404);
        $response->assertJson(
            [
                'status' => 'ERROR',
                'code' => 404,
                'data' => null,
            ]
        );
    }

    /** @test */
    public function it_returns_404_when_employee_not_found()
    {
        $visitSchedule = VisitsSchedule::factory()->create();

        /** @var VisitGroups $group */
        $group = VisitGroups::factory()->create(
            [
                'visit_id' => $visitSchedule->getId(),
            ]
        );

        $nonExistentEmployeeId = 9999;

        $response = $this->postJson("/api/v1/planning/groups/{$group->getId()}/employee/add/$nonExistentEmployeeId");

        $response->assertStatus(404);
        $response->assertJson(
            [
                'status' => 'ERROR',
                'code' => 404,
                'data' => null,
            ]
        );
    }

    /** @test */
    public function it_returns_error_when_employee_already_in_group()
    {
        /** @var VisitsSchedule $visitSchedule */
        $visitSchedule = VisitsSchedule::factory()->create();

        /** @var VisitGroups $group */
        $group = VisitGroups::factory()->create(
            [
                'visit_id' => $visitSchedule->getId(),
            ]
        );

        /** @var Employees $employee */
        $employee = Employees::factory()->create();

        VisitAttendance::factory()->create(
            [
                'visit_group_id' => $group->getId(),
                'employee_id' => $employee->getId(),
            ]
        );

        $response = $this->postJson("/api/v1/planning/groups/{$group->getId()}/employee/add/{$employee->getId()}");

        $response->assertStatus(500);
        $response->assertJson(
            [
                'status' => 'ERROR',
                'code' => 500,
                'data' => null,
            ]
        );
    }

    /** @test */
    public function it_returns_unauthorized_without_authentication()
    {
        auth()->forgetGuards();

        /** @var VisitsSchedule $visitSchedule */
        $visitSchedule = VisitsSchedule::factory()->create();

        /** @var VisitGroups $group */
        $group = VisitGroups::factory()->create(
            [
                'visit_id' => $visitSchedule->getId(),
            ]
        );

        /** @var Employees $employee */
        $employee = Employees::factory()->create();

        $response = $this->postJson("/api/v1/planning/groups/{$group->getId()}/employee/add/{$employee->getId()}");

        $response->assertStatus(401);
    }
}