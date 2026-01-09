<?php

namespace App\Filament\Admin\Resources\Salaries\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;

class SalaryForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                self::calculateTotal($set, $employee->basic_salary, $get('allowances'), $get('deductions'));
                            }
                        }
                    }),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, $state, $get('allowances'), $get('deductions'));
                    }),
                TextInput::make('allowances')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, $get('basic_salary'), $state, $get('deductions'));
                    }),
                TextInput::make('deductions')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, $get('basic_salary'), $get('allowances'), $state);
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

    protected static function calculateTotal(Set $set, $basic, $allowance, $deduction)
    {
        $basic = floatval($basic ?? 0);
        $allowance = floatval($allowance ?? 0);
        $deduction = floatval($deduction ?? 0);

        $set('total', $basic + $allowance - $deduction);
    }
}
