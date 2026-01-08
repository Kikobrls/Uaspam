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
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                        if (!$state) {
                            return;
                        }
                        $employee = Employee::find($state);
                        if ($employee) {
                            $set('basic_salary', $employee->basic_salary);
                            $set('total', $employee->basic_salary + (float)$get('allowances') - (float)$get('deductions'));
                        }
                    }),
                Select::make('type')
                    ->options([
                        'monthly' => 'Monthly',
                        'bonus' => 'Bonus',
                        'thr' => 'THR',
                    ])
                    ->required(),
                DatePicker::make('payment_date')
                    ->required()
                    ->default(now()),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ->prefix('Rp'),
                TextInput::make('allowances')
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Get $get, Set $set) => self::calculateTotal($get, $set)),
                TextInput::make('deductions')
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Get $get, Set $set) => self::calculateTotal($get, $set)),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ->prefix('Rp'),
            ]);
    }

    public static function calculateTotal(Get $get, Set $set): void
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');

        $set('total', $basic + $allowances - $deductions);
    }
}
