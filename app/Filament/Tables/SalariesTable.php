<?php

namespace App\Filament\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class SalariesTable
{
    public static function columns(): array
    {
        return [
            TextColumn::make('employee.name')
                ->searchable()
                ->sortable(),
            TextColumn::make('month')
                ->sortable(),
            TextColumn::make('year')
                ->sortable(),
            TextColumn::make('total')
                ->money('IDR')
                ->sortable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'pending' => 'warning',
                    default => 'gray',
                }),
            TextColumn::make('type')
                ->badge(),
            TextColumn::make('payment_date')
                ->date()
                ->sortable(),
        ];
    }

    public static function actions(): array
    {
        return [
            EditAction::make(),
            DeleteAction::make(),
        ];
    }

    public static function bulkActions(): array
    {
         return [
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ];
    }
}
