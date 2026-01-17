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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                // Trigger recalculation
                                $basic = $employee->basic_salary ?? 0;
                                $allowances = 0; // cannot access other fields easily yet
                                $deductions = 0;
                                // Ideally we would get current form state but basic salary is set here
                                $set('total', $basic);
                            }
                        }
                    }),
                Forms\Components\Select::make('month')
                    ->options([
                        'January' => 'January', 'February' => 'February', 'March' => 'March',
                        'April' => 'April', 'May' => 'May', 'June' => 'June',
                        'July' => 'July', 'August' => 'August', 'September' => 'September',
                        'October' => 'October', 'November' => 'November', 'December' => 'December',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('year')
                    ->required()
                    ->numeric()
                    ->default(date('Y')),
                Forms\Components\TextInput::make('basic_salary')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
                    }),
                Forms\Components\TextInput::make('allowances')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
                    }),
                Forms\Components\TextInput::make('deductions')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::calculateTotal($get, $set);
                    }),
                Forms\Components\TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly(),
                Forms\Components\DatePicker::make('payment_date')
                    ->required(),
                Forms\Components\Select::make('type')
                    ->options([
                        'monthly' => 'Monthly Salary',
                        'bonus' => 'Bonus',
                        'thr' => 'THR',
                    ])
                    ->required()
                    ->default('monthly'),
            ]);
    }

    public static function calculateTotal(Get $get, Set $set): void
    {
        $basic = (float) $get('basic_salary');
        $allowances = (float) $get('allowances');
        $deductions = (float) $get('deductions');

        $set('total', $basic + $allowances - $deductions);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('month'),
                Tables\Columns\TextColumn::make('year'),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'monthly' => 'success',
                        'bonus' => 'warning',
                        'thr' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
