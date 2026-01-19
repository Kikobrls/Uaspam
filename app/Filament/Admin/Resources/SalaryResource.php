<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SalaryResource\Pages;
use App\Filament\Schemas\SalaryForm;
use App\Filament\Tables\SalaryTable;
use App\Models\Salary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class SalaryResource extends Resource
{
    protected static ?string $model = Salary::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Penggajian';

    protected static ?string $modelLabel = 'Penggajian';

    protected static ?string $pluralModelLabel = 'Penggajian';

    public static function form(Form $form): Form
    {
        return SalaryForm::configure($form);
    }

    public static function table(Table $table): Table
    {
        return SalaryTable::configure($table);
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
