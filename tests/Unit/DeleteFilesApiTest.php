<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Files;
use App\Models\User;
use App\Repositories\FilesRepository;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DeleteFilesApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        Sanctum::actingAs($user);
    }

    /** @test */
    public function it_can_delete_file(): void
    {
        /** @var Files $file */
        $file = Files::factory()->create();

        $response = $this->deleteJson("/api/v1/files/{$file->getId()}");

        $response->assertStatus(200);

        $response->assertJson(
            [
                'status' => 'OK',
                'code' => 200,
                'message' => 'Success',
                'data' => null
            ]
        );

        static::assertDatabaseMissing('files', [
            'id' => $file->getId(),
        ]);
    }

    /** @test */
    public function it_returns_404_when_file_not_found(): void
    {
        $nonExistentFileId = 9999;

        $response = $this->deleteJson("/api/v1/files/$nonExistentFileId");

        $response->assertStatus(404);
        $response->assertJson(
            [
                'status' => 'ERROR',
                'code' => 404,
                'message' => 'File not found'
            ]
        );
    }

    /** @test */
    public function it_returns_unauthorized_without_authentication(): void
    {
        auth()->forgetGuards();

        /** @var Files $file */
        $file = Files::factory()->create();

        $response = $this->deleteJson("/api/v1/files/{$file->getId()}");

        $response->assertStatus(401);
    }

    /** @test */
    public function it_handles_service_exceptions(): void
    {
        // Создаем файл, но мокаем репозиторий для симуляции ошибки
        /** @var Files $file */
        $file = Files::factory()->create();

        $this->mock(FilesRepository::class, function ($mock) use ($file) {
            $mock->shouldReceive('find')
                ->with($file->getId())
                ->andReturn($file);

            $mock->shouldReceive('delete')
                ->with($file->getId())
                ->andThrow(new Exception('Database error'));
        });

        $response = $this->deleteJson("/api/v1/files/{$file->getId()}");

        $response->assertStatus(500);
        $response->assertJson(
            [
                'status' => 'ERROR',
                'code' => 500,
                'message' => 'Database error'
            ]
        );
    }

    /** @test */
    public function it_works_with_string_id_parameter(): void
    {
        /** @var Files $file */
        $file = Files::factory()->create();

        $response = $this->deleteJson('/api/v1/files/' . $file->getId());

        $response->assertStatus(200);

        static::assertDatabaseMissing('files', [
            'id' => $file->getId(),
        ]);
    }
}