<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function show(Salary $salary)
    {
        return view('payslip', compact('salary'));
    }
}
