<?php

namespace App\Filament\Admin\Resources\Employees\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;

class EmployeeForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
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
                DatePicker::make('join_date')
                    ->required(),
                TextInput::make('basic_salary')
                    ->numeric()
                    ->prefix('IDR')
                    ->maxValue(9999999999999.99)
                    ->required(),
            ]);
    }
}
