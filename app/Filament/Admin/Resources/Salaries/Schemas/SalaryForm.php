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
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            $basic = $employee?->basic_salary ?? 0;
                            $set('basic_salary', $basic);
                            $set('allowances', 0);
                            $set('deductions', 0);
                            $set('total', $basic);
                        }
                    }),

                TextInput::make('basic_salary')
                    ->label('Basic Salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->live(), // Needed so Get can see it immediately after Set

                TextInput::make('allowances')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $basic = (float) $get('basic_salary');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + (float) $state - $deductions);
                    }),

                TextInput::make('deductions')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $set('total', $basic + $allowances - (float) $state);
                    }),

                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly(),

                DatePicker::make('payment_date')
                    ->required()
                    ->default(now()),

                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
