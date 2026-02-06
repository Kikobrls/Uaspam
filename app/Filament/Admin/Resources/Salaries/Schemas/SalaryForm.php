<?php

namespace App\Filament\Admin\Resources\Salaries\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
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
                    ->afterStateUpdated(function ($set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                $set('allowances', 0);
                                $set('deductions', 0);
                                $set('total', $employee->basic_salary);
                            }
                        }
                    }),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->disabled()
                    ->dehydrated(),
                TextInput::make('allowances')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($get, $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('deductions')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($get, $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->disabled()
                    ->dehydrated(),
                DatePicker::make('payment_date')
                    ->required()
                    ->default(now()),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
