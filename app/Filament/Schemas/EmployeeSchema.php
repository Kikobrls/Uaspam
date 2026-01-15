<?php

namespace App\Filament\Schemas;

use Filament\Forms;
use Filament\Forms\Form;

class EmployeeSchema
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('department_id')
                    ->relationship('department', 'name')
                    ->required(),
                Forms\Components\TextInput::make('position')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('basic_salary')
                    ->numeric()
                    ->prefix('IDR')
                    ->maxValue(9999999999999.99)
                    ->default(0),
                Forms\Components\DatePicker::make('join_date')
                    ->required(),
            ]);
    }
}
