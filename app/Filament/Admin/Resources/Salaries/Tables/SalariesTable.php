<?php

namespace App\Filament\Admin\Resources\Salaries\Tables;

use App\Models\Salary;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SalariesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('basic_salary')
                    ->numeric()
                    ->prefix('IDR ')
                    ->sortable(),
                TextColumn::make('allowances')
                    ->numeric()
                    ->prefix('IDR ')
                    ->sortable(),
                TextColumn::make('deductions')
                    ->numeric()
                    ->prefix('IDR ')
                    ->sortable(),
                TextColumn::make('total')
                    ->numeric()
                    ->prefix('IDR ')
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('payment_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'cancelled' => 'danger',
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('payslip')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->url(fn (Salary $record) => route('salaries.payslip', $record))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
