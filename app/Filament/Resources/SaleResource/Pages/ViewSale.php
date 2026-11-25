<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Actions\Action;

class ViewSale extends ViewRecord
{
    protected static string $resource = SaleResource::class;

    public function getTitle(): string
    {
        return 'Detail Transaksi';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                TextEntry::make('invoice')
                    ->label('Nomor Invoice'),

                TextEntry::make('user.name')
                    ->label('Kasir'),

                TextEntry::make('total')
                    ->label('Total Belanja')
                    ->money('IDR'),

                TextEntry::make('paid')
                    ->label('Uang Bayar')
                    ->money('IDR'),

                TextEntry::make('change')
                    ->label('Kembalian')
                    ->money('IDR'),

                TextEntry::make('created_at')
                    ->label('Tanggal Transaksi')
                    ->dateTime(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label('Cetak Struk')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url(fn () => route('receipt.print', [
                    'id' => $this->record->id,
                ]))
                ->openUrlInNewTab(),
        ];
    }
}
