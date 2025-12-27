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
                    ->label('Employee')
                    ->relationship('employee', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('amount', $employee->basic_salary);
                            }
                        }
                    }),
                Select::make('type')
                    ->options([
                        'monthly' => 'Monthly Salary',
                        'bonus' => 'Bonus',
                        'allowance' => 'Allowance',
                    ])
                    ->default('monthly')
                    ->required(),
                TextInput::make('amount')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                DatePicker::make('payment_date')
                    ->default(now())
                    ->required(),
            ]);
    }
}
