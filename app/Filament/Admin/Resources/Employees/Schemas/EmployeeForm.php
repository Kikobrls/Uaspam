<?php

namespace App\Filament\Admin\Resources\Employees\Schemas;

use App\Models\Department;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->label('Department')
                    ->searchable()
                    ->required(),
                TextInput::make('position')
                    ->required()
                    ->maxLength(255),
                TextInput::make('basic_salary')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->default(0),
                DatePicker::make('join_date')
                    ->required(),
            ]);
    }
}
