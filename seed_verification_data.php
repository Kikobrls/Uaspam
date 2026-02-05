<?php

use App\Models\Department;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\User;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = User::firstOrCreate([
    'email' => 'admin@example.com',
], [
    'name' => 'Admin',
    'password' => bcrypt('password'),
]);

$department = Department::create(['name' => 'IT']);
$employee = Employee::create([
    'name' => 'John Verifier',
    'email' => 'verify@example.com',
    'department_id' => $department->id,
    'position' => 'Tester',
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
    'status' => 'paid',
]);

echo $salary->id;
