<?php

namespace Tests\Unit;

use App\Enums\OrderStatuses;
use App\Models\Orders;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UpdateOrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_order_with_valid_data()
    {
        // Arrange: Create a user and authenticate
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Arrange: Create an order
        $order = Orders::factory()->create(
            [
                'order_number' => '12345',
                'status' => OrderStatuses::IN_PROGRESS,
            ]
        );

        // Define valid update data
        $updateData = [
            'status' => OrderStatuses::PARTIALLY_DONE,
        ];

        // Act: Send the PUT request
        $response = $this->withHeaders(
            [
                'Authorization' => 'Bearer ' . $user->createToken(
                        'test-token'
                    )->plainTextToken,
            ]
        )->putJson("/api/v1/orders/{$order->id}", $updateData);

        // Assert: Check response status
        $response->assertOk();

        // Assert: Check response structure
        $response->assertJsonStructure(
            [
                'data' => [
                    'id',
                    'number',
                    'status',
                ],
            ]
        );

        // Assert: Verify that the order was updated in the database
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => $updateData['status'],
        ]);
    }

    public function test_update_order_with_invalid_data()
    {
        // Arrange: Create a user and authenticate
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Arrange: Create an order
        $order = Orders::factory()->create(
            [
                'status' => 'pending',
            ]
        );

        // Define invalid update data (e.g., missing required fields)
        $updateData = [
            'status' => '', // Invalid because it's empty
        ];

        // Act: Send the PUT request
        $response = $this->withHeaders(
            [
                'Authorization' => 'Bearer ' . $user->createToken(
                        'test-token'
                    )->plainTextToken,
            ]
        )->putJson("/api/v1/orders/{$order->id}", $updateData);

        // Assert: Check response status
        $response->assertStatus(422); // Validation error

        // Assert: Check response structure for validation errors
        $response->assertJsonValidationErrors(['status']);
    }

    public function test_update_nonexistent_order()
    {
        // Arrange: Create a user and authenticate
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Act: Send the PUT request for a nonexistent order
        $response = $this->withHeaders(
            [
                'Authorization' => 'Bearer ' . $user->createToken(
                        'test-token'
                    )->plainTextToken,
            ]
        )->putJson('/api/v1/orders/99999', [
            'status' => 'completed',
        ]);

        // Assert: Check response status
        $response->assertStatus(404); // Not found
    }
}