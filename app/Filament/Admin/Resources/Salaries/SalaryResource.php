<?php

namespace App\Filament\Admin\Resources\Salaries;

use App\Filament\Admin\Resources\Salaries\Pages\CreateSalary;
use App\Filament\Admin\Resources\Salaries\Pages\EditSalary;
use App\Filament\Admin\Resources\Salaries\Pages\ListSalaries;
use App\Models\Employee;
use App\Models\Salary;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class SalaryResource extends Resource
{
    protected static ?string $model = Salary::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Penggajian';

    protected static ?string $modelLabel = 'Gaji';

    protected static ?string $pluralModelLabel = 'Penggajian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('employee_id')
                    ->label('Karyawan')
                    ->relationship('employee', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $employee = Employee::find($state);
                            if ($employee) {
                                $set('basic_salary', $employee->basic_salary);
                                $set('allowances', 0);
                                $set('deductions', 0);
                                self::calculateTotal($set, $employee->basic_salary, 0, 0);
                            }
                        }
                    }),

                TextInput::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated()
                    ->afterStateHydrated(function (Set $set, $state) {
                         // Ensure it's treated as number
                    }),

                TextInput::make('allowances')
                    ->label('Tunjangan')
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                        self::calculateTotal($set, $get('basic_salary'), $state, $get('deductions'));
                    }),

                TextInput::make('deductions')
                    ->label('Potongan')
                    ->numeric()
                    ->default(0)
                    ->prefix('IDR')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                        self::calculateTotal($set, $get('basic_salary'), $get('allowances'), $state);
                    }),

                TextInput::make('total')
                    ->label('Total Gaji')
                    ->numeric()
                    ->prefix('IDR')
                    ->readOnly()
                    ->dehydrated(),

                DatePicker::make('period_start')
                    ->label('Awal Periode')
                    ->required(),

                DatePicker::make('period_end')
                    ->label('Akhir Periode')
                    ->required(),

                DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->required()
                    ->default(now()),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'processed' => 'Processed',
                        'paid' => 'Paid',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }

    public static function calculateTotal(Set $set, $basic, $allowances, $deductions)
    {
        $basic = (float) $basic;
        $allowances = (float) $allowances;
        $deductions = (float) $deductions;

        $set('total', $basic + $allowances - $deductions);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('period_start')
                    ->label('Periode')
                    ->date()
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total Gaji')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'processed' => 'warning',
                        'pending' => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => ListSalaries::route('/'),
            'create' => CreateSalary::route('/create'),
            'edit' => EditSalary::route('/{record}/edit'),
        ];
    }
}
