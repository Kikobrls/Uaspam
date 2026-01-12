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
                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                self::calculateTotal($get, $set);
                            }
                        }
                    }),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
                    }),
                TextInput::make('allowances')
                    ->default(0)
                    ->numeric()
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
                    }),
                TextInput::make('deductions')
                    ->default(0)
                    ->numeric()
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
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

    protected static function calculateTotal(Get $get, Set $set): void
    {
        $basic = floatval($get('basic_salary') ?? 0);
        $allowances = floatval($get('allowances') ?? 0);
        $deductions = floatval($get('deductions') ?? 0);

        $set('total', $basic + $allowances - $deductions);
    }
}
