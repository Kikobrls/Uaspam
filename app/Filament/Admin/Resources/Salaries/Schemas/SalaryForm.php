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
                    ->label('Employee')
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                        if (! $state) {
                            return;
                        }
                        $employee = Employee::find($state);
                        if ($employee) {
                            $set('amount', $employee->basic_salary);
                        }
                    }),
                TextInput::make('amount')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->default(0),
                DatePicker::make('payment_date')
                    ->required()
                    ->default(now()),
                Select::make('type')
                    ->options([
                        'monthly' => 'Monthly',
                        'bonus' => 'Bonus',
                        'allowance' => 'Allowance',
                    ])
                    ->required()
                    ->default('monthly'),
            ]);
    }
}
