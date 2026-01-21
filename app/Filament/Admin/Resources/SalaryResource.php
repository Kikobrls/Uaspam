<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SalaryResource\Pages;
use App\Models\Employee;
use App\Models\Salary;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalaryResource extends Resource
{
    protected static ?string $model = Salary::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    public static function getModelLabel(): string
    {
        return __('Penggajian');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Penggajian');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employee_id')
                    ->label(__('Karyawan'))
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                self::calculateTotal($set, $employee->basic_salary);
                            }
                        }
                    }),
                Forms\Components\DatePicker::make('period_start')
                    ->label(__('Periode Mulai'))
                    ->required(),
                Forms\Components\DatePicker::make('period_end')
                    ->label(__('Periode Selesai'))
                    ->required(),
                Forms\Components\TextInput::make('basic_salary')
                    ->label(__('Gaji Pokok'))
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ->dehydrated()
                    ->prefix('IDR'),
                Forms\Components\TextInput::make('allowances')
                    ->label(__('Tunjangan'))
                    ->numeric()
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, $get('basic_salary'), $state, $get('deductions'));
                    }),
                Forms\Components\TextInput::make('deductions')
                    ->label(__('Potongan'))
                    ->numeric()
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        self::calculateTotal($set, $get('basic_salary'), $get('allowances'), $state);
                    }),
                Forms\Components\TextInput::make('total')
                    ->label(__('Total'))
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ->dehydrated()
                    ->prefix('IDR'),
                Forms\Components\Select::make('status')
                    ->label(__('Status'))
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }

    protected static function calculateTotal(Set $set, $basicSalary, $allowances = 0, $deductions = 0): void
    {
        $total = (float) $basicSalary + (float) $allowances - (float) $deductions;
        $set('total', max(0, $total));
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.name')
                    ->label(__('Karyawan'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('period_start')
                    ->label(__('Periode'))
                    ->date()
                    ->description(fn (Salary $record): string => $record->period_end->format('d M Y')),
                Tables\Columns\TextColumn::make('total')
                    ->label(__('Total Gaji'))
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'cancelled' => 'danger',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
