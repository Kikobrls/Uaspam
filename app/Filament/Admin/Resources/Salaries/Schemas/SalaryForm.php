<?php

namespace App\Filament\Admin\Resources\Salaries\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Schemas\Schema;

class SalaryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $employeeId = $get('employee_id');
                        if ($employeeId) {
                            $employee = Employee::find($employeeId);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                $basic = (float) $employee->basic_salary;
                                $allowances = (float) $get('allowances');
                                $deductions = (float) $get('deductions');
                                $set('total', $basic + $allowances - $deductions);
                            }
                        }
                    }),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('allowances')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('deductions')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly(),
                DatePicker::make('payment_date')
                    ->required(),
                Select::make('type')
                    ->options([
                        'monthly' => 'Monthly',
                        'bonus' => 'Bonus',
                        'allowance' => 'Allowance',
                    ])
                    ->required(),
            ]);
    }
}
