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
                    ->label(__('Karyawan'))
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                $set('allowances', 0);
                                $set('deductions', 0);
                                $set('total', $employee->basic_salary);
                            }
                        }
                    }),

                DatePicker::make('period_start')
                    ->label(__('Periode Mulai'))
                    ->required(),

                DatePicker::make('period_end')
                    ->label(__('Periode Selesai'))
                    ->required(),

                TextInput::make('basic_salary')
                    ->label(__('Gaji Pokok'))
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('allowances')
                    ->label(__('Tunjangan'))
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),

                TextInput::make('deductions')
                    ->label(__('Potongan'))
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $basic = (float) $get('basic_salary');
                        $allowances = (float) $get('allowances');
                        $deductions = (float) $get('deductions');
                        $set('total', $basic + $allowances - $deductions);
                    }),

                TextInput::make('total')
                    ->label(__('Total Gaji'))
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated(),

                DatePicker::make('payment_date')
                    ->label(__('Tanggal Bayar')),

                Select::make('status')
                    ->label(__('Status'))
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
