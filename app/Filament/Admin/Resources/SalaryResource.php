<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SalaryResource\Pages;
use App\Filament\Schemas\SalarySchema;
use App\Filament\Tables\SalariesTable;
use App\Models\Salary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class SalaryResource extends Resource
{
    protected static ?string $model = Salary::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema(SalarySchema::schema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(SalariesTable::columns())
            ->filters([
                //
            ])
            ->actions(SalariesTable::actions())
            ->bulkActions(SalariesTable::bulkActions());
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSalaries::route('/'),
            'create' => Pages\CreateSalary::route('/create'),
            'edit' => Pages\EditSalary::route('/{record}/edit'),
        ];
    }
}
