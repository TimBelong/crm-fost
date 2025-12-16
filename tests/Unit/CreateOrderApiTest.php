<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\OrderTypes;
use App\Models\ClientBranches;
use App\Models\Companies;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CreateOrderApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);
    }

    /** @test */
    public function it_can_create_order(): void
    {
        /** @var Companies $company */
        $company = Companies::factory()->create();

        /** @var ClientBranches $clientBranch */
        $clientBranch = ClientBranches::factory()->create();

        $orderData = [
            'company_id' => $company->getId(),
            'order_number' => 'ORD-2025-001',
            'type' => OrderTypes::REGULAR,
            'client_branch_id' => $clientBranch->getId(),
            'until_date' => '2025-06-15',
            'note' => 'Срочный заказ на обслуживание оборудования',
            'hmg' => 'HMG-12345',
            'run' => 'RUN-67890',
            'delayed_fault' => false,
            'status' => 'new',
            'work_status' => 'pending',
        ];

        $response = $this->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(200);

        $response->assertJson([
                                  'status' => 'OK',
                                  'code' => 200,
                              ]);

        $response->assertJsonStructure([
                                           'status',
                                           'code',
                                           'data' => [
                                               'id',
                                               'number',
                                               'type',
                                               'client_branch_id',
                                               'company_id',
                                               'until_date',
                                               'note',
                                               'hmg',
                                               'run',
                                               'status',
                                               'work_status',
                                               'work_start_time',
                                               'work_end_time',
                                               'main_file',
                                               'photo_files' => [
                                                   'before',
                                                   'after',
                                               ],
                                           ],
                                       ]);

        static::assertDatabaseHas('orders', [
            'company_id' => $company->getId(),
            'order_number' => 'ORD-2025-001',
            'type' => OrderTypes::REGULAR,
            'client_branch_id' => $clientBranch->getId(),
            'until_date' => '2025-06-15',
            'note' => 'Срочный заказ на обслуживание оборудования',
            'hmg' => 'HMG-12345',
            'run' => 'RUN-67890',
            'delayed_fault' => false,
            'status' => 'new',
            'work_status' => 'pending',
        ]);
    }

    /** @test */
    public function it_returns_404_when_company_not_found(): void
    {
        /** @var ClientBranches $clientBranch */
        $clientBranch = ClientBranches::factory()->create();

        $orderData = [
            'company_id' => 9999,
            'order_number' => 'ORD-2025-001',
            'type' => OrderTypes::REGULAR,
            'client_branch_id' => $clientBranch->getId(),
            'until_date' => '2025-06-15',
        ];

        $response = $this->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['company_id']);
    }

    /** @test */
    public function it_returns_404_when_client_branch_not_found(): void
    {
        /** @var Companies $company */
        $company = Companies::factory()->create();

        $orderData = [
            'company_id' => $company->getId(),
            'order_number' => 'ORD-2025-001',
            'type' => OrderTypes::REGULAR,
            'client_branch_id' => 9999,
            'until_date' => '2025-06-15',
        ];

        $response = $this->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['client_branch_id']);
    }

    /** @test */
    public function it_returns_validation_error_for_invalid_order_type(): void
    {
        /** @var Companies $company */
        $company = Companies::factory()->create();

        /** @var ClientBranches $clientBranch */
        $clientBranch = ClientBranches::factory()->create();

        $orderData = [
            'company_id' => $company->getId(),
            'order_number' => 'ORD-2025-001',
            'type' => 'invalid_type',
            'client_branch_id' => $clientBranch->getId(),
            'until_date' => '2025-06-15',
        ];

        $response = $this->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['type']);
    }

    /** @test */
    public function it_returns_validation_error_for_missing_required_fields(): void
    {
        $response = $this->postJson('/api/v1/orders');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(
            [
                'company_id',
                'order_number',
                'type',
                'client_branch_id',
                'until_date',
            ]
        );
    }

    /** @test */
    public function it_returns_validation_error_for_invalid_date_format(): void
    {
        /** @var Companies $company */
        $company = Companies::factory()->create();

        /** @var ClientBranches $clientBranch */
        $clientBranch = ClientBranches::factory()->create();

        $orderData = [
            'company_id' => $company->getId(),
            'order_number' => 'ORD-2025-001',
            'type' => OrderTypes::REGULAR,
            'client_branch_id' => $clientBranch->getId(),
            'until_date' => 'invalid-date',
        ];

        $response = $this->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['until_date']);
    }

    /** @test */
    public function it_returns_unauthorized_without_authentication(): void
    {
        auth()->forgetGuards();

        /** @var Companies $company */
        $company = Companies::factory()->create();

        /** @var ClientBranches $clientBranch */
        $clientBranch = ClientBranches::factory()->create();

        $orderData = [
            'company_id' => $company->getId(),
            'order_number' => 'ORD-2025-001',
            'type' => OrderTypes::REGULAR,
            'client_branch_id' => $clientBranch->getId(),
            'until_date' => '2025-06-15',
        ];

        $response = $this->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(401);
    }
}