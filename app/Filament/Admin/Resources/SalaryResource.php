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

    protected static ?string $navigationLabel = 'Penggajian';

    protected static ?string $modelLabel = 'Gaji';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employee_id')
                    ->label('Karyawan')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        $employee = Employee::find($state);
                        if ($employee) {
                            $set('basic_salary', $employee->basic_salary);
                            // Trigger recalculation
                            $set('total', (float) $employee->basic_salary);
                        }
                    }),
                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\DatePicker::make('period_start')
                            ->label('Periode Mulai')
                            ->required(),
                        Forms\Components\DatePicker::make('period_end')
                            ->label('Periode Selesai')
                            ->required(),
                    ]),

                Forms\Components\TextInput::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->required()
                    ->readOnly()
                    ->dehydrated()
                    ->numeric()
                    ->prefix('Rp'),

                Forms\Components\TextInput::make('allowances')
                    ->label('Tunjangan')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::updateTotal($get, $set);
                    })
                    ->prefix('Rp'),

                Forms\Components\TextInput::make('deductions')
                    ->label('Potongan')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::updateTotal($get, $set);
                    })
                    ->prefix('Rp'),

                Forms\Components\TextInput::make('total')
                    ->label('Total Gaji')
                    ->required()
                    ->readOnly()
                    ->dehydrated()
                    ->numeric()
                    ->prefix('Rp'),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Dibayar',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }

    public static function updateTotal(Get $get, Set $set): void
    {
        $basic = (float) $get('basic_salary') ?: 0;
        $allowances = (float) $get('allowances') ?: 0;
        $deductions = (float) $get('deductions') ?: 0;

        $set('total', $basic + $allowances - $deductions);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('period_start')
                    ->label('Periode')
                    ->date('M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total')
                    ->label('Total Gaji')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Dibayar',
                    ]),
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
