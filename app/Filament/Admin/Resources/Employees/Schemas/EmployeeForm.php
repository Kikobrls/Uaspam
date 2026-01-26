<?php

namespace App\Filament\Admin\Resources\Employees\Schemas;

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
                    ->label(__('Nama'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Select::make('department_id')
                    ->label(__('Departemen'))
                    ->relationship('department', 'name')
                    ->required(),
                TextInput::make('position')
                    ->label(__('Jabatan'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('basic_salary')
                    ->label(__('Gaji Pokok'))
                    ->numeric()
                    ->prefix('IDR')
                    ->required(),
                DatePicker::make('join_date')
                    ->label(__('Tanggal Bergabung'))
                    ->required(),
            ]);
    }
}
