<?php

namespace App\Filament\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;

class SalaryForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('employee_id')
                    ->label('Pegawai')
                    ->relationship('employee', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $employee = Employee::find($state);
                        if ($employee) {
                            $set('basic_salary', $employee->basic_salary);
                            self::calculateTotal($set, $get);
                        }
                    }),
                DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->default(now())
                    ->required(),
                Select::make('type')
                    ->label('Tipe Penggajian')
                    ->options([
                        'monthly' => 'Bulanan',
                        'bonus' => 'Bonus',
                        'thr' => 'THR',
                    ])
                    ->default('monthly')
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
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        self::calculateTotal($set, $get);
                    }),
                TextInput::make('deductions')
                    ->label('Potongan')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        self::calculateTotal($set, $get);
                    }),
                TextInput::make('total')
                    ->label('Total Gaji')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated(),
            ]);
    }

    protected static function calculateTotal(Set $set, Get $get): void
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');

        $set('total', $basic + $allowances - $deductions);
    }
}
