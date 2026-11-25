<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;

class Stok extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Stok';

    protected static ?string $title = 'Data Stok';

    protected static ?int $navigationSort = -96;

    protected static string $view = 'filament.pages.stok';

    public string $activeTab = 'data';

    public function table(Table $table): Table
    {
        $query = match ($this->activeTab) {
            'masuk' => StockIn::query()->with(['product', 'supplier', 'user']),
            'keluar' => StockOut::query()->with(['product', 'user']),
            default => Product::query(),
        };

        $columns = match ($this->activeTab) {
            'masuk' => [
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')->searchable(),
                Tables\Columns\TextColumn::make('supplier.name')
                    ->label('Supplier'),
                Tables\Columns\TextColumn::make('qty')
                    ->label('Jumlah'),
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')->date('d M Y'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Input Oleh'),
            ],

            'keluar' => [
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')->searchable(),
                Tables\Columns\TextColumn::make('qty')
                    ->label('Jumlah'),
                Tables\Columns\TextColumn::make('reason')
                    ->label('Alasan')->badge(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')->date('d M Y'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Input Oleh'),
            ],

            default => [
                Tables\Columns\TextColumn::make('id')
                    ->label('No')->rowIndex(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Produk')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(fn (Product $record) =>
                        $record->stock <= 0 ? 'Habis' :
                        ($record->stock <= 5 ? 'Stok Menipis' : 'Tersedia')
                    )
                    ->color(fn (string $state) => match ($state) {
                        'Habis' => 'danger',
                        'Stok Menipis' => 'warning',
                        default => 'success',
                    }),
            ],
        };

        return $table
            ->query($query)
            ->columns($columns)
            ->striped()
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label(fn () => $this->activeTab === 'masuk'
                        ? 'Tambah Stok Masuk'
                        : 'Tambah Stok Keluar')
                    ->visible(fn () => $this->activeTab !== 'data')
                    ->form(fn () => $this->getStockForm())
                    ->using(fn (array $data) => $this->createStockRecord($data)),
            ])
            ->actions(
                $this->activeTab === 'data'
                    ? [
                        Tables\Actions\Action::make('edit')
                            ->label('Edit')
                            ->icon('heroicon-o-pencil-square')
                            ->url(fn (Product $record) =>
                                \App\Filament\Resources\ProductResource::getUrl(
                                    'edit',
                                    ['record' => $record]
                                )
                            ),
                    ]
                    : [
                        Tables\Actions\EditAction::make()
                            ->form(fn () => $this->getStockForm())
                            ->using(fn (Model $record, array $data) =>
                                $this->updateStockRecord($record, $data)
                            ),

                        Tables\Actions\DeleteAction::make()
                            ->using(fn (Model $record) =>
                                $this->deleteStockRecord($record)
                            ),
                    ]
            )
            ->defaultSort('created_at', 'desc');
    }

    protected function getStockForm(): array
    {
        return [
            \Filament\Forms\Components\Select::make('product_id')
                ->label('Produk')
                ->relationship('product', 'name')
                ->searchable()
                ->preload()
                ->required(),

            ...($this->activeTab === 'masuk'
                ? [
                    \Filament\Forms\Components\Select::make('supplier_id')
                        ->label('Supplier')
                        ->relationship('supplier', 'name')
                        ->searchable()
                        ->preload(),
                ]
                : []),

            \Filament\Forms\Components\TextInput::make('qty')
                ->label('Jumlah')
                ->numeric()
                ->minValue(1)
                ->required(),

            \Filament\Forms\Components\DatePicker::make('date')
                ->label('Tanggal')
                ->default(now())
                ->required(),

            ...($this->activeTab === 'keluar'
                ? [
                    \Filament\Forms\Components\Select::make('reason')
                        ->label('Alasan')
                        ->options([
                            'Rusak' => 'Rusak',
                            'Hilang' => 'Hilang',
                            'Kedaluwarsa' => 'Kedaluwarsa',
                            'Lainnya' => 'Lainnya',
                        ])
                        ->required(),
                ]
                : []),

            \Filament\Forms\Components\Textarea::make('note')
                ->label('Keterangan'),
        ];
    }

    protected function createStockRecord(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $product = Product::whereKey($data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $data['user_id'] = Auth::id();

            if ($this->activeTab === 'masuk') {
                $record = StockIn::create($data);
                $product->increment('stock', $record->qty);

                return $record;
            }

            if ($product->stock < $data['qty']) {
                Notification::make()
                    ->title('Stok tidak mencukupi')
                    ->body("Stok tersedia hanya {$product->stock}")
                    ->danger()
                    ->send();

                $this->halt();
            }

            $record = StockOut::create($data);
            $product->decrement('stock', $record->qty);

            return $record;
        });
    }

    protected function updateStockRecord(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            $isStockIn = $record instanceof StockIn;

            $oldProduct = Product::whereKey($record->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $newProductId = $data['product_id'];

            $newProduct = Product::whereKey($newProductId)
                ->lockForUpdate()
                ->firstOrFail();

            // Kembalikan pengaruh transaksi lama.
            if ($isStockIn) {
                $oldProduct->decrement('stock', $record->qty);
            } else {
                $oldProduct->increment('stock', $record->qty);
            }

            // Validasi stok setelah transaksi lama dikembalikan.
            if (! $isStockIn && $newProduct->stock < $data['qty']) {
                Notification::make()
                    ->title('Stok tidak mencukupi')
                    ->body("Stok tersedia hanya {$newProduct->stock}")
                    ->danger()
                    ->send();

                $this->halt();
            }

            $record->update($data);

            // Terapkan pengaruh transaksi yang baru.
            if ($isStockIn) {
                $newProduct->increment('stock', $data['qty']);
            } else {
                $newProduct->decrement('stock', $data['qty']);
            }

            return $record;
        });
    }

    protected function deleteStockRecord(Model $record): void
    {
        DB::transaction(function () use ($record) {
            $product = Product::whereKey($record->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($record instanceof StockIn) {
                $product->decrement('stock', $record->qty);
            } else {
                $product->increment('stock', $record->qty);
            }

            $record->delete();
        });
    }
}
