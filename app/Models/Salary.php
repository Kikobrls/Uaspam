<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [
        'employee_id',
        'payment_date',
        'basic_salary',
        'allowances',
        'deductions',
        'total',
        'status',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'total' => 'decimal:2',
        'payment_date' => 'date',
    ];

    protected static function booted()
    {
        static::saving(function ($salary) {
            $salary->total = $salary->basic_salary + $salary->allowances - $salary->deductions;
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
