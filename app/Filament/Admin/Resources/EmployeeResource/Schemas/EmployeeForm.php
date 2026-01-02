<?php

namespace App\Filament\Admin\Resources\EmployeeResource\Schemas;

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
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('position')
                    ->required()
                    ->maxLength(255),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                DatePicker::make('join_date')
                    ->required(),
            ]);
    }
}
