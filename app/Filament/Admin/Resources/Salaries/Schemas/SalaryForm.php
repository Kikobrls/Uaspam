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
                    ->afterStateUpdated(function (Set $set, $state) {
                        if (!$state) return;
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
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly()
                    ->dehydrated(), // Ensure it's saved even if readOnly
                TextInput::make('allowances')
                    ->label('Tunjangan')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('deductions')
                    ->label('Potongan')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),
                TextInput::make('total')
                    ->label('Total Gaji')
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly()
                    ->dehydrated(),
                DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->required(),
                Select::make('type')
                    ->label('Tipe')
                    ->options([
                        'monthly' => 'Bulanan',
                        'bonus' => 'Bonus',
                        'allowance' => 'Tunjangan Lain',
                    ])
                    ->default('monthly')
                    ->required(),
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
}
