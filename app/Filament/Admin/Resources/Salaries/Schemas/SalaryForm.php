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
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('amount', $employee->basic_salary);
                            }
                        }
                    }),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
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
