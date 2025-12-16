<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Files;
use App\Models\Orders;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\Console\Output\ConsoleOutput;
use Tests\TestCase;

/**
 * php artisan test --filter=OrdersApiTest
 */
class OrdersApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_orders_with_bearer_token()
    {
        // Create a test user and authenticate with Sanctum
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Arrange: Create sample data
        $orders = Orders::factory()
            ->count(15)
            ->create();

        foreach ($orders as $order) {
            // Attach the main file
            $order->file()->save(Files::factory()->main($order->id)->make());

            // Attach 'before' visit files
            $order->visitFilesBefore()->saveMany(
                Files::factory()->orderVisit($order->id, 'before')->count(2)->make()
            );

            // Attach 'after' visit files
            $order->visitFilesAfter()->saveMany(
                Files::factory()->orderVisit($order->id, 'after')->count(2)->make()
            );
        }

        $this->casePageSize($user);
//        $this->caseOrderNumberFilter($user, $orders[0]);
//        $this->caseOrderBy($user);
    }

    private function caseOrderBy(User $user)
    {
        $response = $this->withHeaders(
            [
                'Authorization' => 'Bearer ' . $user->createToken('test-token')->plainTextToken,
            ]
        )->getJson('/api/v1/orders?order_by=order_number&sort=desc');

//        $output = new ConsoleOutput();
//        $output->writeln(json_encode($response->json(), JSON_PRETTY_PRINT));

        // Assert: Check the response status
        $response->assertOk();

        // Assert specific values
        $responseData = $response->json('data');

        foreach ($responseData as $key => $value) {
            if ($key === 0) {
                continue;
            }

            $this->assertLessThanOrEqual(
                Arr::get($responseData, $key - 1 . '.number'),
                Arr::get($responseData, $key . '.number')
            );
        }
    }

    private function caseOrderNumberFilter(User $user, Orders $order)
    {
        // Act: Make a GET request to the endpoint
        $response = $this->withHeaders(
            [
                'Authorization' => 'Bearer ' . $user->createToken('test-token')->plainTextToken,
            ]
        )->getJson("/api/v1/orders?order_number={$order->getOrderNumber()}&page_size=10&order_by=number");

//        $output = new ConsoleOutput();
//        $output->writeln(json_encode($response->json(), JSON_PRETTY_PRINT));

        // Assert: Check the response status
        $response->assertOk();

        // Assert specific values
        $responseData = $response->json('data');
        $this->assertArrayHasKey(0, $responseData);
        $this->assertEquals($order->getId(), Arr::get($responseData, '0.id'));
        $this->assertEquals($order->getOrderNumber(), Arr::get($responseData, '0.number'));
        $this->assertEquals($order->getStatus(), Arr::get($responseData, '0.status'));
    }

    private function casePageSize($user)
    {
        // Act: Make a GET request to the endpoint
        $response = $this->withHeaders(
            [
                'Authorization' => 'Bearer ' . $user->createToken('test-token')->plainTextToken,
            ]
        )->getJson('/api/v1/orders?page_size=10');

        $output = new ConsoleOutput();
        $output->writeln(json_encode($response->json(), JSON_PRETTY_PRINT));

        // Assert: Check the response status
        $response->assertOk();

        // Assert: Validate the response JSON structure
        $response->assertJsonStructure(
            [
                'status',
                'code',
                'message',
                'data' => [
                    '*' => [ // this represents each item in the "data" array
                             'id',
                             'number',
                             'status',
                             'main_file' => [
                                 'id',
                                 'url',
                                 'thumbnail_url',
                                 'thumgnail_url',
                                 'comments' => [],
                             ],
                             'photo_files' => [
                                 'before' => [
                                     '*' => [
                                         'id',
                                         'url',
                                         'thumbnail_url',
                                         'thumgnail_url',
                                         'comments' => [],
                                     ],
                                 ],
                                 'after' => [
                                     '*' => [
                                         'id',
                                         'url',
                                         'thumbnail_url',
                                         'thumgnail_url',
                                         'comments' => [],
                                     ],
                                 ],
                             ],
                    ],
                ],
            ]
        );

        // Assert: Validate pagination details
        $response->assertJsonPath('meta.per_page', 10); // Verify per_page is set to 10
    }
}