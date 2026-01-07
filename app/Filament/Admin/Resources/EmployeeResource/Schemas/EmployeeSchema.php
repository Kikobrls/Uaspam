<?php

namespace App\Filament\Admin\Resources\EmployeeResource\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;

class EmployeeSchema
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR'),
                DatePicker::make('join_date')
                    ->required(),
            ]);
    }
}
