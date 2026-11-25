<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Models\Sale;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Support\Enums\IconPosition;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';

    protected static ?string $navigationLabel = 'Riwayat Transaksi';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static bool $shouldRegisterNavigation = false;

    public static function table(Table $table): Table
    {
        return $table
            // Transaksi terbaru tampil paling atas
            ->defaultSort('created_at', 'desc')

            ->columns([
                Tables\Columns\TextColumn::make('invoice')
                    ->label('Invoice')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Kasir'),

                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('paid')
                    ->label('Bayar')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('change')
                    ->label('Kembalian')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Transaksi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])

            ->actions([
                // Tombol Detail
                Tables\Actions\ViewAction::make()
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->iconPosition(IconPosition::Before)
                    ->color('info')
                    ->button(),

                // Tombol Cetak Struk
                Tables\Actions\Action::make('receipt')
                    ->label('Cetak Struk')
                    ->icon('heroicon-o-printer')
                    ->iconPosition(IconPosition::Before)
                    ->color('success')
                    ->button()
                    ->url(fn ($record) => route('receipt.print', [
                        'id' => $record->id,
                    ]))
                    ->openUrlInNewTab(),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\SaleResource\RelationManagers\DetailsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSales::route('/'),
            'view' => Pages\ViewSale::route('/{record}'),
        ];
    }
}
