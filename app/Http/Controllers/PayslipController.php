<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function __invoke(Salary $salary)
    {
        return view('payslip', [
            'salary' => $salary,
            'employee' => $salary->employee,
        ]);
    }
}
