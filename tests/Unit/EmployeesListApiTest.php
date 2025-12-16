<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Employees;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmployeesListApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        Sanctum::actingAs($user);
    }

    /** @test */
    public function it_returns_paginated_employees_list()
    {
        Employees::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/employees/list');

        $response->assertStatus(200);

        $response->assertJsonStructure(
            [
                'data' => [
                    '*' => [
                        'id',
                        'first_name',
                        'last_name',
                        'id_document',
                    ],
                ],
                'links',
                'meta',
            ]
        );

        static::assertCount(5, $response->json('data'));
    }

    /** @test */
    public function it_filters_employees_by_first_name()
    {
        Employees::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        Employees::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);
        Employees::factory()->create(['first_name' => 'John', 'last_name' => 'Smith']);

        $response = $this->getJson('/api/v1/employees/list?firstName=John');

        $response->assertStatus(200);

        $responseData = $response->json('data');

        static::assertCount(2, $responseData);

        $firstNames = array_column($responseData, 'first_name');
        static::assertContains('John', $firstNames);
        static::assertNotContains('Jane', $firstNames);
    }

    /** @test */
    public function it_filters_employees_by_last_name()
    {
        Employees::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        Employees::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);
        Employees::factory()->create(['first_name' => 'John', 'last_name' => 'Smith']);

        $response = $this->getJson('/api/v1/employees/list?lastName=Smith');

        $response->assertStatus(200);

        $responseData = $response->json('data');

        static::assertCount(2, $responseData);

        $lastNames = array_column($responseData, 'last_name');
        static::assertContains('Smith', $lastNames);
        static::assertNotContains('Doe', $lastNames);
    }

    /** @test */
    public function it_filters_employees_by_id_document()
    {
        Employees::factory()->create(['id_document' => '1234567890']);
        Employees::factory()->create(['id_document' => '2345678901']);
        Employees::factory()->create(['id_document' => '1234567999']);

        $response = $this->getJson('/api/v1/employees/list?idDoc=12345');

        $response->assertStatus(200);

        $responseData = $response->json('data');

        static::assertCount(2, $responseData);

        $idDocuments = array_column($responseData, 'id_document');
        static::assertContains('1234567890', $idDocuments);
        static::assertContains('1234567999', $idDocuments);
        static::assertNotContains('2345678901', $idDocuments);
    }

    /** @test */
    public function it_paginates_employees_list()
    {
        Employees::factory()->count(15)->create();

        $response = $this->getJson('/api/v1/employees/list?page=1');

        $response->assertStatus(200);

        $response->assertJsonStructure(
            [
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ]
        );

        $response->assertJson(
            [
                'meta' => [
                    'total' => 15,
                    'current_page' => 1,
                    'per_page' => 15,
                ],
            ]
        );

        static::assertCount(15, $response->json('data'));
    }

    /** @test */
    public function it_combines_multiple_filters()
    {
        Employees::factory()->create(['first_name' => 'John', 'last_name' => 'Doe', 'id_document' => '1234567890']);
        Employees::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith', 'id_document' => '2345678901']);
        Employees::factory()->create(['first_name' => 'John', 'last_name' => 'Smith', 'id_document' => '3456789012']);
        Employees::factory()->create(['first_name' => 'Sarah', 'last_name' => 'Smith', 'id_document' => '4567890123']);

        $response = $this->getJson('/api/v1/employees/list?firstName=John&lastName=Smith');

        $response->assertStatus(200);

        $responseData = $response->json('data');

        static::assertCount(1, $responseData);

        static::assertEquals('John', $responseData[0]['first_name']);
        static::assertEquals('Smith', $responseData[0]['last_name']);
        static::assertEquals('3456789012', $responseData[0]['id_document']);
    }

    /** @test */
    public function it_returns_unauthorized_without_authentication()
    {
        auth()->forgetGuards();

        $response = $this->getJson('/api/v1/employees/list');

        $response->assertStatus(401);
    }
}