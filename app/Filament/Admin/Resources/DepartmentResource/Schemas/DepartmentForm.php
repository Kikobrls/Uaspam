<?php

namespace App\Filament\Admin\Resources\DepartmentResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;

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
