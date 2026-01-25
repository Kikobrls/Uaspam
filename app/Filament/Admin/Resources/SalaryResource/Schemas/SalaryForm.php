<?php

namespace App\Filament\Admin\Resources\SalaryResource\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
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
                    ->afterStateUpdated(function ($state, Set $set) {
                        if ($state) {
                            $employee = \App\Models\Employee::find($state);
                            $basic = $employee?->basic_salary ?? 0;
                            $set('basic_salary', $basic);
                            $set('allowances', 0);
                            $set('deductions', 0);
                            $set('total', $basic);
                        }
                    }),
                DatePicker::make('period_start')->required(),
                DatePicker::make('period_end')->required(),
                DatePicker::make('payment_date'),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ->dehydrated()
                    ->prefix('IDR'),
                TextInput::make('allowances')
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('deductions')
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ->dehydrated()
                    ->prefix('IDR'),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
