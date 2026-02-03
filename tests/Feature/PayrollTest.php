<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    public function test_salary_calculation_is_correct()
    {
        // Setup
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'department_id' => $department->id,
            'position' => 'Developer',
            'join_date' => now(),
            'basic_salary' => 5000000,
        ]);

        // Action
        $salary = Salary::create([
            'employee_id' => $employee->id,
            'payment_date' => now(),
            'basic_salary' => 5000000,
            'allowances' => 1000000,
            'deductions' => 500000,
            'total' => 0, // Should be recalculated by observer
            'status' => 'pending',
        ]);

        // Assert
        $this->assertEquals(5500000, $salary->total); // 5m + 1m - 0.5m = 5.5m
    }

    public function test_payslip_page_can_be_rendered()
    {
        $user = User::factory()->create();

        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'department_id' => $department->id,
            'position' => 'Developer',
            'join_date' => now(),
            'basic_salary' => 5000000,
        ]);

        $salary = Salary::create([
            'employee_id' => $employee->id,
            'payment_date' => now(),
            'basic_salary' => 5000000,
            'allowances' => 0,
            'deductions' => 0,
            'total' => 5000000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('salaries.payslip', $salary));

        $response->assertStatus(200);
        $response->assertSee('Slip Gaji');
        $response->assertSee('John Doe');
    }
}
