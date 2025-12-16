<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Models\User;
use App\Services\FilesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\MockObject\Exception;
use Tests\TestCase;

class SendFilesApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        Sanctum::actingAs($user);
        Storage::fake('s3');
    }

    /** @test
     * @throws Exception
     */
    public function it_can_send_file_for_order(): void
    {
        $this->mockFilesService();

        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'relation_id' => $order->getId(),
            'relation_type' => 'order',
            'status' => 'completed',
            'files_list' => ['test_photo_data'],
        ];

        $response = $this->postJson('/api/v1/files/send', $requestData);

        if ($response->status() !== 200) {
            dump($response->json());
        }

        $response->assertJsonStructure(
            [
                'status',
                'code',
                'message',
                'data' => [
                    'upload_status',
                    'urls',
                    'files',
                ],
            ]
        );

        $response->assertJson(
            [
                'status' => 'OK',
                'code' => 200,
                'message' => 'Success',
                'data' => [
                    'upload_status' => 'success',
                ],
            ]
        );
    }

    /** @test
     * @throws Exception
     */
    public function it_can_send_file_for_visit(): void
    {
        $this->mockFilesService();

        /** @var VisitsSchedule $visit */
        $visit = VisitsSchedule::factory()->create();

        $requestData = [
            'relation_id' => $visit->getId(),
            'relation_type' => 'visit',
            'status' => 'in_progress',
            'files_list' => ['test_photo_data'],
        ];

        $response = $this->postJson('/api/v1/files/send', $requestData);

        $response->assertStatus(200);
        $response->assertJson(
            [
                'status' => 'OK',
                'code' => 200,
                'message' => 'Success',
                'data' => [
                    'upload_status' => 'success',
                ],
            ]
        );
    }

    /** @test */
    public function it_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/files/send');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['relation_id', 'relation_type']);
    }


    /** @test */
    public function it_returns_error_when_file_upload_fails(): void
    {
        $this->mock(FilesService::class, function ($mock) {
            $mock->shouldReceive('storeFiles')
                ->once()
                ->andReturn(
                    [
                        'upload_status' => 'failed',
                        'failed_files' => [
                            [
                                'index' => 0,
                                'message' => 'Invalid file format',
                            ],
                        ],
                    ]
                );
        });

        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'relation_id' => $order->getId(),
            'relation_type' => 'order',
            'files_list' => ['invalid_data'],
        ];

        $response = $this->postJson('/api/v1/files/send', $requestData);

        $response->assertStatus(400);
        $response->assertJson(
            [
                'status' => 'ERROR',
                'code' => 400,
            ]
        );
    }

    /** @test */
    public function it_returns_unauthorized_without_authentication(): void
    {
        auth()->forgetGuards();

        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'relation_id' => $order->getId(),
            'relation_type' => 'order',
            'files_list' => ['test_photo_data'],
        ];

        $response = $this->postJson('/api/v1/files/send', $requestData);

        $response->assertStatus(401);
    }

    /** @test
     * @throws Exception
     */
    public function it_accepts_empty_photos_array(): void
    {
        $this->mockFilesService();

        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'relation_id' => $order->getId(),
            'relation_type' => 'order',
            'status' => 'completed',
            'files_list' => [],
        ];

        $response = $this->postJson('/api/v1/files/send', $requestData);

        $response->assertStatus(200);
        $response->assertJson(
            [
                'status' => 'OK',
                'code' => 200,
                'message' => 'Success',
                'data' => [
                    'upload_status' => 'success',
                ],
            ]
        );
    }

    /** @test */
    public function it_handles_service_exceptions(): void
    {
        $this->mock(FilesService::class, function ($mock) {
            $mock->shouldReceive('storeFiles')
                ->once()
                ->andThrow(new \Exception('Service error'));
        });

        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'relation_id' => $order->getId(),
            'relation_type' => 'order',
            'files_list' => ['test_photo_data'],
        ];

        $response = $this->postJson('/api/v1/files/send', $requestData);

        $response->assertStatus(500);
        $response->assertJson(
            [
                'status' => 'ERROR',
                'code' => 500,
            ]
        );
    }

    /** @test
     * @throws Exception
     */
    public function it_works_with_valid_integer_types(): void
    {
        $this->mockFilesService();

        /** @var Orders $order */
        $order = Orders::factory()->create();

        $requestData = [
            'relation_id' => $order->getId(),
            'relation_type' => 'order',
            'status' => 'completed',
            'files_list' => ['test_files_data'],
        ];

        $response = $this->postJson('/api/v1/files/send', $requestData);

        $response->assertStatus(200);
        $response->assertJson(
            [
                'status' => 'OK',
                'code' => 200,
                'message' => 'Success',
            ]
        );
    }

    /**
     * @throws Exception
     */
    private function mockFilesService(): void
    {
        $mockService = $this->createMock(FilesService::class);
        $mockService->method('storeFiles')
            ->willReturn([
                             'upload_status' => 'success',
                             'urls' => ['http://example.com/file1.jpg'],
                             'files' => [
                                 [
                                     'id' => 1,
                                     'url' => 'http://example.com/file1.jpg',
                                     'thumbnail_url' => 'http://example.com/thumb1.jpg',
                                 ],
                             ],
                         ]);

        $this->app->instance(FilesService::class, $mockService);
    }
}