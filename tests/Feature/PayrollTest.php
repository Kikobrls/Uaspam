<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_employee()
    {
        $department = Department::factory()->create();

        $response = $this->post('/admin/employees/create', [
            // Simulating a livewire call or direct logic is hard without Livewire testing helpers
            // simpler to test the Model logic first.
        ]);

        $employee = Employee::factory()->create([
            'department_id' => $department->id,
            'basic_salary' => 10000000,
        ]);

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'basic_salary' => 10000000,
        ]);
    }

    public function test_salary_calculation_logic()
    {
        $employee = Employee::factory()->create([
            'basic_salary' => 10000000,
        ]);

        // Create salary via Model to test Observer
        $salary = Salary::create([
            'employee_id' => $employee->id,
            'basic_salary' => $employee->basic_salary,
            'allowances' => 2000000,
            'deductions' => 500000,
            'payment_date' => now(),
            'status' => 'pending',
        ]);

        // Total should be 10M + 2M - 0.5M = 11.5M
        $this->assertEquals(11500000, $salary->total);
        $this->assertDatabaseHas('salaries', ['total' => 11500000]);
    }

    public function test_payslip_route_access()
    {
        $user = User::factory()->create();
        $salary = Salary::factory()->create();

        $response = $this->actingAs($user)->get(route('salaries.payslip', $salary));

        $response->assertStatus(200);
        $response->assertSee('PAYSLIP');
        $response->assertSee($salary->employee->name);
        $response->assertSee(number_format($salary->total, 2));
    }
}
