<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Actions\Action;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Produk';

    // Produk tepat di bawah Kategori
    protected static ?string $navigationGroup = null;

    protected static ?int $navigationSort = -97;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Select::make('category_id')
                ->relationship('category', 'name')
                ->label('Kategori')
                ->required(),

            Forms\Components\TextInput::make('barcode')
                ->label('Barcode')
                ->placeholder('Masukkan barcode produk')
                ->unique(ignoreRecord: true)
                ->suffixAction(
                    Action::make('generateBarcode')
                        ->icon('heroicon-o-sparkles')
                        ->tooltip('Generate Barcode Otomatis')
                        ->action(function ($set) {
                            do {
                                $barcode = '899' . random_int(
                                    100000000,
                                    999999999
                                );
                            } while (
                                Product::where('barcode', $barcode)->exists()
                            );

                            $set('barcode', $barcode);
                        })
                ),

            Forms\Components\TextInput::make('name')
                ->label('Nama Produk')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('stock')
                ->label('Stok')
                ->numeric()
                ->default(0)
                ->required(),

            Forms\Components\TextInput::make('purchase_price')
                ->label('Harga Modal')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            Forms\Components\TextInput::make('selling_price')
                ->label('Harga Jual')
                ->numeric()
                ->prefix('Rp')
                ->required(),

           Forms\Components\FileUpload::make('image')
    ->label('Foto Produk')
    ->image()
    ->disk('public')
    ->directory('products')
    ->visibility('public')
    ->imagePreviewHeight('150px')
    ->maxSize(2048),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([

                // NO
                Tables\Columns\TextColumn::make('id')
                    ->label('No')
                    ->rowIndex()
                    ->weight('bold')
                    ->color('primary'),

               Tables\Columns\ImageColumn::make('image')
    ->label('Foto')
    ->disk('public')
    ->visibility('public')
    ->square()
    ->size(55),
                // BARCODE
                Tables\Columns\TextColumn::make('barcode')
                    ->label('Barcode')
                    ->searchable()
                    ->copyable(),

                // PRODUK
                Tables\Columns\TextColumn::make('name')
                    ->label('Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                // KATEGORI
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),

                // STOK
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state <= 5 ? 'danger' : 'success'),

                // HARGA JUAL
                Tables\Columns\TextColumn::make('selling_price')
                    ->label('Harga Jual')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

            ])
            ->actions([

                // CETAK BARCODE
                Tables\Actions\Action::make('barcode')
                    ->label('Cetak Barcode')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(
                        fn (Product $record) =>
                            route('barcode.print', $record->id)
                    )
                    ->openUrlInNewTab(),

                // EDIT
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->color('primary'),

                // HAPUS
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus'),

            ])
            ->actionsColumnLabel('Aksi')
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
