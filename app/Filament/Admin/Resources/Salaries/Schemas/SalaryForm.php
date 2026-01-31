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
                    ->label('Karyawan')
                    ->searchable()
                    ->preload()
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
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly(),

                TextInput::make('allowances')
                    ->label('Tunjangan')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::updateTotal($get, $set);
                    }),

                TextInput::make('deductions')
                    ->label('Potongan')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::updateTotal($get, $set);
                    }),

                TextInput::make('total')
                    ->label('Total Gaji')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly(),

                DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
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

    protected static function updateTotal(Get $get, Set $set): void
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');

        $set('total', $basic + $allowances - $deductions);
    }
}
