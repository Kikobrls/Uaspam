<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'email',
        'department_id',
        'position',
        'basic_salary',
        'join_date',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'join_date' => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }
}
