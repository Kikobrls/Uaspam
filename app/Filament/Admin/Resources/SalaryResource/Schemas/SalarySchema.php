<?php

namespace App\Filament\Admin\Resources\SalaryResource\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;

class SalarySchema
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $employeeId = $get('employee_id');
                        if ($employeeId) {
                            $employee = Employee::find($employeeId);
                            if ($employee) {
                                $set('amount', $employee->basic_salary);
                            }
                        }
                    }),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('IDR'),
                DatePicker::make('date')
                    ->required(),
                Select::make('type')
                    ->options([
                        'monthly' => 'Monthly',
                        'bonus' => 'Bonus',
                    ])
                    ->required(),
            ]);
    }
}
