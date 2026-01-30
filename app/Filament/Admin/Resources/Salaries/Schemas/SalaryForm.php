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
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        if ($state) {
                            $employee = Employee::find($state);
                            $basic = $employee?->basic_salary ?? 0;
                            $set('basic_salary', $basic);

                            $allowances = (float) $get('allowances') ?: 0;
                            $deductions = (float) $get('deductions') ?: 0;
                            $set('total', $basic + $allowances - $deductions);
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
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        $basic = (float) $get('basic_salary') ?: 0;
                        $allowances = (float) $state ?: 0;
                        $deductions = (float) $get('deductions') ?: 0;
                        $set('total', $basic + $allowances - $deductions);
                    }),

                TextInput::make('deductions')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        $basic = (float) $get('basic_salary') ?: 0;
                        $allowances = (float) $get('allowances') ?: 0;
                        $deductions = (float) $state ?: 0;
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
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
