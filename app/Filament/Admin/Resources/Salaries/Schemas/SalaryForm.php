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
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        if (! $state) {
                            return;
                        }
                        $employee = Employee::find($state);
                        if ($employee) {
                            $basic = $employee->basic_salary ?? 0;
                            $set('basic_salary', $basic);

                            $allowances = (float) $get('allowances');
                            $deductions = (float) $get('deductions');
                            $set('total', $basic + $allowances - $deductions);
                        }
                    }),
                TextInput::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->numeric()
                    ->prefix('IDR')
                    ->disabled()
                    ->dehydrated()
                    ->required(),
                TextInput::make('allowances')
                    ->label('Tunjangan')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('deductions')
                    ->label('Potongan')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('total')
                    ->label('Total Gaji')
                    ->numeric()
                    ->prefix('IDR')
                    ->disabled()
                    ->dehydrated()
                    ->required(),
                DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'processed' => 'Processed',
                        'paid' => 'Paid',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
