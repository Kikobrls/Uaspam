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
                    ->required()
                    ->label('Nama Lengkap')
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->required()
                    ->label('Departemen')
                    ->searchable()
                    ->preload(),
                TextInput::make('position')
                    ->required()
                    ->label('Jabatan')
                    ->maxLength(255),
                DatePicker::make('join_date')
                    ->required()
                    ->label('Tanggal Bergabung'),
                TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->label('Gaji Pokok'),
            ]);
    }
}
