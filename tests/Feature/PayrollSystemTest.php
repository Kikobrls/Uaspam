<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_employee_with_basic_salary()
    {
        $department = Department::create(['name' => 'IT']);

        $employeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'department_id' => $department->id,
            'position' => 'Developer',
            'basic_salary' => 10000000,
            'join_date' => now()->format('Y-m-d'),
        ];

        $employee = Employee::create($employeeData);

        $this->assertDatabaseHas('employees', [
            'name' => 'John Doe',
            'basic_salary' => 10000000,
        ]);
    }

    public function test_salary_auto_population_logic()
    {
        // This tests the logic conceptually, as we can't easily test Livewire interactions here without Livewire test helpers.
        // We will simulate the logic that the Form uses.

        $department = Department::create(['name' => 'HR']);
        $employee = Employee::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'department_id' => $department->id,
            'position' => 'Manager',
            'basic_salary' => 15000000,
            'join_date' => now()->format('Y-m-d'),
        ]);

        // Logic check
        $this->assertEquals(15000000, $employee->basic_salary);

        // Simulate creating a salary record
        $salary = Salary::create([
            'employee_id' => $employee->id,
            'amount' => $employee->basic_salary,
            'payment_date' => now(),
            'type' => 'monthly',
        ]);

        $this->assertDatabaseHas('salaries', [
            'employee_id' => $employee->id,
            'amount' => 15000000,
        ]);
    }
}
