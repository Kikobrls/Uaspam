<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function show(Salary $salary)
    {
        $salary->load('employee.department');
        return view('payslip', compact('salary'));
    }
}
