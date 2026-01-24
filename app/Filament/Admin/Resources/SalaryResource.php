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

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Penggajian';
    protected static ?string $modelLabel = 'Penggajian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Rincian Gaji')
                    ->schema([
                        Forms\Components\Select::make('employee_id')
                            ->relationship('employee', 'name')
                            ->label('Karyawan')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state) {
                                if ($state) {
                                    $employee = Employee::find($state);
                                    if ($employee) {
                                        $set('basic_salary', $employee->basic_salary);
                                        $set('allowances', 0);
                                        $set('deductions', 0);
                                        $set('total', $employee->basic_salary);
                                    }
                                }
                            }),

                        Forms\Components\TextInput::make('basic_salary')
                            ->label('Gaji Pokok')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->required()
                            ->live(),

                        Forms\Components\TextInput::make('allowances')
                            ->label('Tunjangan')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::calculateTotal($get, $set);
                            }),

                        Forms\Components\TextInput::make('deductions')
                            ->label('Potongan')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::calculateTotal($get, $set);
                            }),

                        Forms\Components\TextInput::make('total')
                            ->label('Total Gaji')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Periode & Status')
                    ->schema([
                        Forms\Components\DatePicker::make('period_start')
                            ->label('Awal Periode')
                            ->required(),
                        Forms\Components\DatePicker::make('period_end')
                            ->label('Akhir Periode')
                            ->required(),
                        Forms\Components\DatePicker::make('payment_date')
                            ->label('Tanggal Pembayaran'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Dibayar',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->default('pending')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function calculateTotal(Get $get, Set $set): void
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');

        $total = $basic + $allowances - $deductions;
        $set('total', $total);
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
                    ->formatStateUsing(fn ($record) => $record->period_start->format('d M Y') . ' - ' . $record->period_end->format('d M Y')),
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
