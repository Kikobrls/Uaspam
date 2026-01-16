<?php

namespace App\Filament\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class EmployeeSchema
{
    public static function schema(): array
    {
        return [
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255),
            Select::make('department_id')
                ->relationship('department', 'name')
                ->required(),
            TextInput::make('position')
                ->required()
                ->maxLength(255),
            TextInput::make('basic_salary')
                ->required()
                ->numeric()
                ->prefix('IDR')
                ->maxValue(9999999999999.99),
            DatePicker::make('join_date')
                ->required(),
        ];
    }
}
