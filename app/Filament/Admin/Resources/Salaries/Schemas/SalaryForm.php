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
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                self::calculateTotal($set, (float) $employee->basic_salary, 0, 0);
                            }
                        }
                    }),

                DatePicker::make('period')
                    ->required(),

                Select::make('type')
                    ->options([
                        'monthly' => 'Monthly',
                        'bonus' => 'Bonus',
                        'thr' => 'THR',
                    ])
                    ->required()
                    ->default('monthly'),

                TextInput::make('basic_salary')
                    ->label('Basic Salary')
                    ->numeric()
                    ->prefix('IDR')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, (float) $state, (float) $get('allowances'), (float) $get('deductions'));
                    }),

                TextInput::make('allowances')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, (float) $get('basic_salary'), (float) $state, (float) $get('deductions'));
                    }),

                TextInput::make('deductions')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, (float) $get('basic_salary'), (float) $get('allowances'), (float) $state);
                    }),

                TextInput::make('total')
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->required(),
            ]);
    }

    protected static function calculateTotal(Set $set, float $basic, float $allowances, float $deductions): void
    {
        $total = $basic + $allowances - $deductions;
        $set('total', $total);
    }
}
