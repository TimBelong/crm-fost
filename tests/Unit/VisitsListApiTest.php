<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\User;
use App\Models\VisitsSchedule;
use App\Models\ClientBranches;
use App\Models\Employees;
use App\Enums\VisitTypes;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class VisitsListApiTest extends TestCase
{
    use RefreshDatabase;

    private User $managerUser;
    private User $regularUser;
    private Employees $employee;

    protected function setUp(): void
    {
        parent::setUp();

        // Create manager user
        $this->managerUser = User::factory()->create();
        Role::create(['name' => 'manager']);
        $this->managerUser->assignRole('manager');

        // Create regular user with employee
        $this->regularUser = User::factory()->create();
        $this->employee = Employees::factory()->create([
            'user_id' => $this->regularUser->id
        ]);
    }

    /** @test */
    public function manager_can_see_all_visits()
    {
        Sanctum::actingAs($this->managerUser);
        
        $branch = ClientBranches::factory()->create();
        // Create visits with different employees
        VisitsSchedule::factory()->count(3)->create([
            'client_branch_id' => $branch->id,
            'date' => now(),
            'type' => VisitTypes::REGULAR,
            'employee_id' => $this->employee->id
        ]);

        $otherEmployee = Employees::factory()->create();
        VisitsSchedule::factory()->count(2)->create([
            'client_branch_id' => $branch->id,
            'date' => now(),
            'type' => VisitTypes::REGULAR,
            'employee_id' => $otherEmployee->id
        ]);

        $response = $this->getJson('/api/v1/visits');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'date',
                    'type',
                    'group_id',
                    'branch',
                    'orders',
                    'work_start_datetime',
                    'work_end_datetime',
                ],
            ],
            'links',
            'meta',
        ]);

        // Manager should see all 5 visits
        static::assertCount(5, $response->json('data'));
    }

    /** @test */
    public function regular_user_can_see_only_their_visits()
    {
        Sanctum::actingAs($this->regularUser);
        
        $branch = ClientBranches::factory()->create();
        // Create visits for the current employee
        VisitsSchedule::factory()->count(2)->create([
            'client_branch_id' => $branch->id,
            'date' => now(),
            'type' => VisitTypes::REGULAR,
            'employee_id' => $this->employee->id
        ]);

        // Create visits for another employee
        $otherEmployee = Employees::factory()->create();
        VisitsSchedule::factory()->count(3)->create([
            'client_branch_id' => $branch->id,
            'date' => now(),
            'type' => VisitTypes::REGULAR,
            'employee_id' => $otherEmployee->id
        ]);

        $response = $this->getJson('/api/v1/visits');

        $response->assertStatus(200);
        
        // Regular user should see only their 2 visits
        static::assertCount(2, $response->json('data'));
    }

    /** @test */
    public function it_filters_visits_by_date()
    {
        Sanctum::actingAs($this->managerUser);
        
        $branch = ClientBranches::factory()->create();
        $today = now();
        $tomorrow = now()->addDay();

        // Create visit for today
        VisitsSchedule::factory()->create([
            'client_branch_id' => $branch->id,
            'date' => $today,
            'type' => VisitTypes::REGULAR,
            'employee_id' => $this->employee->id
        ]);

        // Create visit for tomorrow
        VisitsSchedule::factory()->create([
            'client_branch_id' => $branch->id,
            'date' => $tomorrow,
            'type' => VisitTypes::REGULAR,
            'employee_id' => $this->employee->id
        ]);

        $response = $this->getJson('/api/v1/visits?date=' . $today->format('Y-m-d'));

        $response->assertStatus(200);
        static::assertCount(1, $response->json('data'));
        
        $visitDate = Carbon::parse($response->json('data.0.date'))->format('Y-m-d');
        static::assertEquals($today->format('Y-m-d'), $visitDate);
    }

    /** @test */
    public function it_filters_visits_by_type()
    {
        Sanctum::actingAs($this->managerUser);
        
        $branch = ClientBranches::factory()->create();
        
        VisitsSchedule::factory()->create([
            'client_branch_id' => $branch->id,
            'date' => now(),
            'type' => VisitTypes::REGULAR,
            'employee_id' => $this->employee->id
        ]);

        VisitsSchedule::factory()->create([
            'client_branch_id' => $branch->id,
            'date' => now(),
            'type' => VisitTypes::ACCIDENT,
            'employee_id' => $this->employee->id
        ]);

        $response = $this->getJson('/api/v1/visits?visitType=' . VisitTypes::REGULAR);

        $response->assertStatus(200);
        static::assertCount(1, $response->json('data'));
        static::assertEquals(VisitTypes::REGULAR, $response->json('data.0.type'));
    }

    /** @test */
    public function it_returns_unauthorized_without_authentication()
    {
        auth()->forgetGuards();

        $response = $this->getJson('/api/v1/visits');

        $response->assertStatus(401);
    }
} 