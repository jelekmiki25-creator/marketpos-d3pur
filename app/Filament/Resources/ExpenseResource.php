<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages;
use App\Models\Expense;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Biaya Operasional';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?string $modelLabel = 'Biaya Operasional';

    protected static ?string $pluralModelLabel = 'Biaya Operasional';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\DatePicker::make('expense_date')
                ->label('Tanggal Pengeluaran')
                ->required()
                ->default(now()),

            Forms\Components\Select::make('category')
                ->label('Kategori')
                ->options([
                    'Listrik' => 'Listrik',
                    'Air' => 'Air',
                    'Transportasi' => 'Transportasi',
                    'Sewa' => 'Sewa',
                    'Gaji' => 'Gaji',
                    'Lainnya' => 'Lainnya',
                ])
                ->required(),

            Forms\Components\TextInput::make('description')
                ->label('Keterangan')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('amount')
                ->label('Jumlah Biaya')
                ->numeric()
                ->prefix('Rp')
                ->minValue(1)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('expense_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->searchable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Keterangan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah Biaya')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Dicatat Oleh'),
            ])
            ->defaultSort('expense_date', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExpenses::route('/'),
            'create' => Pages\CreateExpense::route('/create'),
            'edit' => Pages\EditExpense::route('/{record}/edit'),
        ];
    }
}
