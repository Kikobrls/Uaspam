<?php

namespace App\Filament\Admin\Resources\Salaries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use App\Models\Employee;

class SalaryForm
{
    public static function configure(): array
    {
        return [
            Select::make('employee_id')
                ->relationship('employee', 'name')
                ->required()
                ->live()
                ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                    if (!$state) {
                        return;
                    }
                    $employee = Employee::find($state);
                    if ($employee) {
                        $set('amount', $employee->basic_salary);
                    }
                }),
            TextInput::make('amount')
                ->required()
                ->numeric()
                ->prefix('Rp'),
            DatePicker::make('payment_date')
                ->required()
                ->default(now()),
            TextInput::make('type')
                ->required()
                ->default('Monthly')
                ->maxLength(255),
        ];
    }
}
