<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\Salaries\Pages\CreateSalary;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    public function test_salary_calculation_logic()
    {
        // Setup data
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'department_id' => $department->id,
            'position' => 'Developer',
            'join_date' => now(),
            'basic_salary' => 5000000,
        ]);

        // Create a user to authenticate (Filament requires auth)
        $user = User::factory()->create();

        // Test the Filament Page
        Livewire::actingAs($user)
            ->test(CreateSalary::class)
            ->set('data.employee_id', $employee->id)
            // Verify auto-fill
            ->assertSet('data.basic_salary', 5000000)
            // Test calculation: Add allowance
            ->set('data.allowances', 1000000)
            ->assertSet('data.total', 6000000) // 5m + 1m
            // Test calculation: Add deduction
            ->set('data.deductions', 500000)
            ->assertSet('data.total', 5500000) // 6m - 0.5m
            // Fill required fields
            ->set('data.payment_date', now())
            ->set('data.status', 'pending')
            ->call('create')
            ->assertHasNoErrors();

        // Verify Database
        $this->assertDatabaseHas('salaries', [
            'employee_id' => $employee->id,
            'basic_salary' => 5000000,
            'allowances' => 1000000,
            'deductions' => 500000,
            'total' => 5500000,
        ]);
    }
}
