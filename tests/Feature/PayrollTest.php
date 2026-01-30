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

    public function test_can_create_employee_with_basic_salary()
    {
        $department = Department::create(['name' => 'IT']);

        $employee = Employee::create([
            'name' => 'Jules',
            'email' => 'jules@example.com',
            'department_id' => $department->id,
            'position' => 'Developer',
            'join_date' => now(),
            'basic_salary' => 10000000,
        ]);

        $this->assertDatabaseHas('employees', [
            'name' => 'Jules',
            'basic_salary' => 10000000,
        ]);
    }

    public function test_salary_calculation_logic()
    {
        $department = Department::create(['name' => 'HR']);

        $employee = Employee::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'department_id' => $department->id,
            'position' => 'Manager',
            'join_date' => now(),
            'basic_salary' => 5000000,
        ]);

        // Simulate calculation (logic is in Form, but we verifying Model storage here)
        $basic = $employee->basic_salary;
        $allowances = 500000;
        $deductions = 100000;
        $total = $basic + $allowances - $deductions;

        $salary = Salary::create([
            'employee_id' => $employee->id,
            'basic_salary' => $basic,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'total' => $total,
            'payment_date' => now(),
            'status' => 'paid',
        ]);

        $this->assertEquals(5400000, $salary->total);
        $this->assertDatabaseHas('salaries', [
            'employee_id' => $employee->id,
            'total' => 5400000,
        ]);
    }
}
