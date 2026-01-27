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
                    ->label('Karyawan')
                    ->relationship('employee', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                self::updateTotal($set, (float)$employee->basic_salary, 0, 0);
                            }
                        }
                    })
                    ->required(),

                TextInput::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('allowances')
                    ->label('Tunjangan')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::updateTotal($set, (float)$get('basic_salary'), (float)$state, (float)$get('deductions'));
                    }),

                TextInput::make('deductions')
                    ->label('Potongan')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::updateTotal($set, (float)$get('basic_salary'), (float)$get('allowances'), (float)$state);
                    }),

                TextInput::make('total')
                    ->label('Total Gaji')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated(),

                DatePicker::make('period_start')
                    ->label('Periode Mulai')
                    ->required(),

                DatePicker::make('period_end')
                    ->label('Periode Selesai')
                    ->required(),

                DatePicker::make('payment_date')
                    ->label('Tanggal Bayar')
                    ->default(now()),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Dibayar',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }

    protected static function updateTotal(Set $set, float $basic, float $allowances, float $deductions)
    {
        $set('total', $basic + $allowances - $deductions);
    }
}
