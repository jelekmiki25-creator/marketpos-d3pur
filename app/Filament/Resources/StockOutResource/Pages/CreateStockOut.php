<?php

namespace App\Filament\Resources\StockOutResource\Pages;

use App\Filament\Resources\StockOutResource;
use App\Models\Product;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStockOut extends CreateRecord
{
    protected static string $resource = StockOutResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();

        return $data;
    }

    protected function beforeCreate(): void
    {
        $product = Product::find($this->data['product_id']);

        if (! $product) {
            Notification::make()
                ->title('Produk tidak ditemukan')
                ->danger()
                ->send();

            $this->halt();
        }

        if ($product->stock < $this->data['qty']) {
            Notification::make()
                ->title('Stok tidak mencukupi')
                ->body("Stok tersedia hanya {$product->stock}")
                ->danger()
                ->send();

            $this->halt();
        }
    }

    protected function afterCreate(): void
    {
        $stockOut = $this->record;

        $product = Product::find($stockOut->product_id);

        if ($product) {
            $product->decrement('stock', $stockOut->qty);
        }
    }
}