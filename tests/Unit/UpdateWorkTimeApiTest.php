<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Orders;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UpdateWorkTimeApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        Sanctum::actingAs($user);
    }

    /** @test */
    public function it_can_update_work_time_for_order(): void
    {
        /** @var Orders $order */
        $order = Orders::factory()->create();

        $startTime = Carbon::parse('2024-03-20 09:00:00', 'UTC')->getTimestamp();
        $endTime = Carbon::parse('2024-03-20 17:30:00', 'UTC')->getTimestamp();

        $requestData = [
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];

        $response = $this->postJson("/api/v1/orders/work-time/{$order->getId()}", $requestData);

        $response->assertStatus(200);

        $response->assertJsonStructure(
            [
                'status',
                'code',
                'message',
                'data' => [
                    'id',
                    'number',
                    'status',
                    'work_status',
                    'work_start_time',
                    'work_end_time',
                    'main_file',
                    'photo_files',
                ],
            ]
        );

        $response->assertJson(
            [
                'status' => 'OK',
                'code' => 200,
                'message' => 'Success',
                'data' => [
                    'id' => $order->getId(),
                ],
            ]
        );

        $order->refresh();
        static::assertEquals($startTime, $order->getWorkStartTime()->getTimestamp());
        static::assertEquals($endTime, $order->getWorkEndTime()->getTimestamp());
    }

    /** @test */
    public function it_validates_required_fields(): void
    {
        /** @var Orders $order */
        $order = Orders::factory()->create();

        $response = $this->postJson("/api/v1/orders/work-time/{$order->getId()}");

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['start_time', 'end_time']);
    }

    /** @test */
    public function it_validates_end_time_after_start_time(): void
    {
        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'start_time' => 1710952200, // 2024-03-20 17:30:00 UTC
            'end_time' => 1710921600,   // 2024-03-20 09:00:00 UTC
        ];

        $response = $this->postJson("/api/v1/orders/work-time/{$order->getId()}", $requestData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['end_time']);
    }

    /** @test */
    public function it_returns_404_when_order_not_found(): void
    {
        $nonExistentOrderId = 9999;

        $requestData = [
            'start_time' => 1710921600,
            'end_time' => 1710952200,
        ];

        $response = $this->postJson("/api/v1/orders/work-time/$nonExistentOrderId", $requestData);

        $response->assertStatus(404);
    }

    /** @test */
    public function it_returns_unauthorized_without_authentication(): void
    {
        auth()->forgetGuards();

        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'start_time' => 1710921600,
            'end_time' => 1710952200,
        ];

        $response = $this->postJson("/api/v1/orders/work-time/{$order->getId()}", $requestData);

        $response->assertStatus(401);
    }

    /** @test */
    public function it_accepts_valid_timestamp_format(): void
    {
        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'start_time' => 1710921600, // 2024-03-20 09:00:00 UTC
            'end_time' => 1710952200,   // 2024-03-20 17:30:00 UTC
        ];

        $response = $this->postJson("/api/v1/orders/work-time/{$order->getId()}", $requestData);

        $response->assertStatus(200);

        $order->refresh();
        static::assertEquals(1710921600, $order->getWorkStartTime()->getTimestamp());
        static::assertEquals(1710952200, $order->getWorkEndTime()->getTimestamp());
    }
}