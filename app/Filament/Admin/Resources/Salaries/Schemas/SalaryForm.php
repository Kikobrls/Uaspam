<?php

namespace App\Filament\Admin\Resources\Salaries\Schemas;

use App\Models\Employee;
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
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            $set('basic_salary', $employee?->basic_salary ?? 0);
                            $set('allowances', 0);
                            $set('deductions', 0);
                            // Trigger calculation manually or rely on live() of basic_salary if it triggers?
                            // Setting basic_salary triggers its live cycle? Usually not in Filament v3, unsure about v4.
                            // Better call calc here too.
                            $set('total', $employee?->basic_salary ?? 0);
                        }
                    }),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(fn (Set $set, Get $get) => self::updateTotal($set, $get)),
                TextInput::make('allowances')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(fn (Set $set, Get $get) => self::updateTotal($set, $get)),
                TextInput::make('deductions')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(fn (Set $set, Get $get) => self::updateTotal($set, $get)),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->default(0),
                DatePicker::make('payment_date')
                    ->required(),
                Select::make('type')
                    ->options([
                        'monthly' => 'Monthly',
                        'bonus' => 'Bonus',
                        'allowance' => 'Allowance',
                    ])
                    ->required(),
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

    protected static function updateTotal(Set $set, Get $get)
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');
        $set('total', $basic + $allowances - $deductions);
    }
}
