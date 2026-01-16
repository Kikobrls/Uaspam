<?php

namespace App\Filament\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use App\Models\Employee;

class SalarySchema
{
    public static function schema(): array
    {
        return [
            Select::make('employee_id')
                ->relationship('employee', 'name')
                ->required()
                ->live()
                ->afterStateUpdated(function (Get $get, Set $set, $state) {
                     if (!$state) return;
                     $employee = Employee::find($state);
                     if ($employee) {
                         $set('basic_salary', $employee->basic_salary);
                         self::updateTotal($get, $set);
                     }
                }),
            TextInput::make('month')
                ->numeric()
                ->required()
                ->minValue(1)
                ->maxValue(12)
                ->default(now()->month),
            TextInput::make('year')
                ->numeric()
                ->required()
                ->default(now()->year),
            TextInput::make('basic_salary')
                ->numeric()
                ->prefix('IDR')
                ->required()
                ->live()
                ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotal($get, $set)),
            TextInput::make('allowances')
                ->numeric()
                ->prefix('IDR')
                ->default(0)
                ->live()
                ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotal($get, $set)),
            TextInput::make('deductions')
                ->numeric()
                ->prefix('IDR')
                ->default(0)
                ->live()
                ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotal($get, $set)),
            TextInput::make('total')
                ->numeric()
                ->prefix('IDR')
                ->readOnly()
                ->required(),
             Select::make('type')
                ->options([
                    'monthly' => 'Monthly',
                    'bonus' => 'Bonus',
                ])
                ->default('monthly')
                ->required(),
            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                ])
                ->default('pending')
                ->required(),
            DatePicker::make('payment_date'),
        ];
    }

    public static function updateTotal(Get $get, Set $set): void
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');
        $set('total', $basic + $allowances - $deductions);
    }
}
