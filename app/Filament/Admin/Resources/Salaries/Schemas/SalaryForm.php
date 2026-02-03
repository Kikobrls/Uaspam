<?php

namespace App\Filament\Admin\Resources\Salaries\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class SalaryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->label('Karyawan')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        $employee = Employee::find($state);
                        if ($employee) {
                            $set('basic_salary', $employee->basic_salary);
                            $set('allowances', 0);
                            $set('deductions', 0);
                            $set('total', $employee->basic_salary);
                        }
                    }),
                TextInput::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->disabled()
                    ->dehydrated()
                    ->numeric()
                    ->prefix('IDR'),
                TextInput::make('allowances')
                    ->label('Tunjangan')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
                    }),
                TextInput::make('deductions')
                    ->label('Potongan')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
                    }),
                TextInput::make('total')
                    ->label('Total Gaji')
                    ->disabled()
                    ->dehydrated()
                    ->numeric()
                    ->prefix('IDR'),
                DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->required()
                    ->default(now()),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                    ])
                    ->default('pending')
                    ->required(),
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
