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
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $basicSalary = 0;
                        if ($state) {
                            $employee = Employee::find($state);
                            $basicSalary = $employee?->basic_salary ?? 0;
                        }
                        $set('basic_salary', $basicSalary);

                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basicSalary + $allowances - $deductions);
                    }),

                TextInput::make('basic_salary')
                    ->label('Basic Salary')
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated()
                    ->required(),

                TextInput::make('allowances')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $basicSalary = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basicSalary + $allowances - $deductions);
                    }),

                TextInput::make('deductions')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $basicSalary = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basicSalary + $allowances - $deductions);
                    }),

                TextInput::make('total')
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated()
                    ->required(),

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
