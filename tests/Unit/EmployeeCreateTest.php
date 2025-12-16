<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Livewire\Employees\AddEmployee;
use App\Models\Companies;
use App\Services\EmployeesService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EmployeeCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_creation_successful()
    {
        // Mock EmployeesService
        $employeesServiceMock = $this->mock(EmployeesService::class, function ($mock) {
            $mock->shouldReceive('create')->once()->andReturnTrue();
        });

        // Create a company to associate with the employee
        $company = Companies::factory()->create();

        // Simulate Livewire component with valid data
        Livewire::test(AddEmployee::class)
            ->set('first_name', 'John')
            ->set('last_name', 'Doe')
            ->set('email', 'buga1234@gmail.com')
            ->set('phone', '1234567890')
            ->set('position', 'Manager')
            ->set('company_id', $company->getId())
            ->call('store')
            ->assertHasNoErrors()
            ->assertEmitted('reset'); // Check if the component state was reset

        // Assert that EmployeesService was called with correct data
        $employeesServiceMock->shouldHaveReceived('create')->withArgs(function ($params, $departments, $sendWelcome) {
            return $params['first_name'] === 'John' &&
                $params['last_name'] === 'Doe' &&
                $params['email'] === 'john.doe@example.com' &&
                $params['phone'] === '1234567890' &&
                $params['position'] === 'Manager' &&
                $params['company_id'] !== null; // Ensure company ID is passed
        });
    }

    public function test_validation_fails_for_invalid_data()
    {
        Livewire::test(AddEmployee::class)
            ->set('first_name', '') // Missing required field
            ->set('email', 'not-an-email') // Invalid email
            ->call('store')
            ->assertHasErrors(['first_name', 'email']); // Assert specific validation errors
    }

    public function test_transaction_rolls_back_on_exception()
    {
        // Mock EmployeesService to throw an exception
        $this->mock(EmployeesService::class, function ($mock) {
            $mock->shouldReceive('create')->andThrow(new Exception('Error!'));
        });

        // Create a company to associate with the employee
        $company = Companies::factory()->create();

        Livewire::test(AddEmployee::class)
            ->set('first_name', 'John')
            ->set('last_name', 'Doe')
            ->set('email', 'john.doe@example.com')
            ->set('phone', '1234567890')
            ->set('position', 'Manager')
            ->set('company_id', $company->getId())
            ->call('store')
            ->assertHasErrors('store'); // Assert error was added to the component
    }
}