<?php

namespace App\Filament\Schemas;

use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Employee;
use Filament\Forms\Get;
use Filament\Forms\Set;

class SalarySchema
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $employeeId = $get('employee_id');
                        if ($employeeId) {
                            $employee = Employee::find($employeeId);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                self::calculateTotal($get, $set);
                            }
                        }
                    }),
                Forms\Components\TextInput::make('type')
                    ->required()
                    ->default('monthly'),
                Forms\Components\DatePicker::make('payment_date')
                    ->required(),
                Forms\Components\Section::make('Financial Details')
                    ->schema([
                        Forms\Components\TextInput::make('basic_salary')
                            ->numeric()
                            ->prefix('IDR')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::calculateTotal($get, $set);
                            }),
                        Forms\Components\TextInput::make('allowances')
                            ->numeric()
                            ->prefix('IDR')
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::calculateTotal($get, $set);
                            }),
                        Forms\Components\TextInput::make('deductions')
                            ->numeric()
                            ->prefix('IDR')
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::calculateTotal($get, $set);
                            }),
                        Forms\Components\TextInput::make('total')
                            ->numeric()
                            ->prefix('IDR')
                            ->readOnly(),
                    ])->columns(2),
            ]);
    }

    protected static function calculateTotal(Get $get, Set $set): void
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');
        $total = $basic + $allowances - $deductions;
        $set('total', $total);
    }
}
