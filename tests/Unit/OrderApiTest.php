<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\OrderTypes;
use App\Models\Files;
use App\Models\Orders;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_single_order_with_bearer_token()
    {
        // Create a test user and authenticate with Sanctum
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Create a sample order
        $order = Orders::factory()->create(
            [
                'order_number' => '12345',
                'status' => 'pending',
                'type' => OrderTypes::CUMULATIVE
            ]
        );


        $order->file()->save(Files::factory()->main($order->id)->make());
        $order->visitFilesBefore()->saveMany(Files::factory()->orderVisit($order->id, 'before')->count(2)->make());
        $order->visitFilesAfter()->saveMany(Files::factory()->orderVisit($order->id, 'after')->count(2)->make());

        // Make a GET request to the endpoint
        $response = $this->withHeaders(
            [
                'Authorization' => 'Bearer ' . $user->createToken('test-token')->plainTextToken,
            ]
        )->getJson("/api/v1/orders/{$order->id}");


        // Pretty print JSON to the console
//        $output = new ConsoleOutput();
//        $output->writeln(json_encode($response->json(), JSON_PRETTY_PRINT));

        // Assert the response status and structure
        $response->assertOk();
        $response->assertJsonStructure(
            [
                'data' => [
                    'id',
                    'number',
                    'status',
                    'main_file' => [
                        'id',
                        'url',
                        'thumbnail_url',
                        'comments' => [
                            '*' => [ // For each comment
                                     'id',
                                     'text', // Updated to match `CommentResource`
                                     'created_at',
                            ],
                        ],
                    ],
                    'photo_files' => [
                        'before' => [
                            '*' => [
                                'id',
                                'url',
                                'thumbnail_url',
                                'comments' => [
                                    '*' => [
                                        'id',
                                        'text', // Updated to match `CommentResource`
                                        'created_at',
                                    ],
                                ],
                            ],
                        ],
                        'after' => [
                            '*' => [
                                'id',
                                'url',
                                'thumbnail_url',
                                'comments' => [
                                    '*' => [
                                        'id',
                                        'text', // Updated to match `CommentResource`
                                        'created_at',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ]
        );

        // Assert specific values
        $responseData = $response->json('data');
        $this->assertEquals($order->id, $responseData['id']);
        $this->assertEquals('12345', $responseData['number']);
        $this->assertEquals('pending', $responseData['status']);
    }
}