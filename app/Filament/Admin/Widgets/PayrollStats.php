<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Employee;
use App\Models\Salary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PayrollStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Employees', Employee::count()),
            Stat::make('Total Salaries Paid (All Time)', 'IDR ' . number_format(Salary::where('status', 'paid')->sum('total'), 2)),
            Stat::make('Pending Salaries', Salary::where('status', 'pending')->count()),
        ];
    }
}
