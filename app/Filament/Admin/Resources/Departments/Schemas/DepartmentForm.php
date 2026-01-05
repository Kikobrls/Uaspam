<?php

namespace App\Filament\Admin\Resources\Departments\Schemas;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;

class DepartmentForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
