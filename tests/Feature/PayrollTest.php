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

    public function test_salary_total_calculation_on_save()
    {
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
            'basic_salary' => 5000000,
            'allowances' => 1000000,
            'deductions' => 500000,
            'payment_date' => now(),
            'type' => 'monthly',
            'status' => 'pending',
        ]);

        $this->assertEquals(5500000, $salary->total); // 5m + 1m - 0.5m = 5.5m
    }

    public function test_can_view_payslip()
    {
        $user = User::factory()->create();
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'department_id' => $department->id,
            'position' => 'Manager',
            'join_date' => now(),
            'basic_salary' => 10000000,
        ]);

        $salary = Salary::create([
            'employee_id' => $employee->id,
            'basic_salary' => 10000000,
            'allowances' => 2000000,
            'deductions' => 1000000,
            'payment_date' => now(),
            'type' => 'monthly',
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get(route('salaries.payslip', $salary));

        $response->assertStatus(200);
        $response->assertSee('Slip Gaji');
        $response->assertSee('Jane Doe');
        // number_format defaults to english notation: comma for thousands
        $response->assertSee('11,000,000.00');
    }
}
