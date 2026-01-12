<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [
        'employee_id',
        'basic_salary',
        'allowances',
        'deductions',
        'total',
        'payment_date',
        'type',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
