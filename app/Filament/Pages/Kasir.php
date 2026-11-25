<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class Kasir extends Page
{
    use WithPagination;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Kasir';
    protected static ?string $navigationGroup = null;
    protected static ?int $navigationSort = -93;
    protected static ?string $title = 'Kasir MarketPOS';
    protected static string $view = 'filament.pages.kasir';

    public $activeTab = 'kasir';
    public $cart = [];
    public $search = '';
    public $barcode = '';
    public $paid = 0;
    public $searchInvoice = '';

    public function updatedActiveTab()
    {
        $this->resetPage();
    }

    public function scanBarcode()
    {
        $barcode = trim($this->barcode);

        if ($barcode === '') {
            return;
        }

        $product = Product::where('barcode', $barcode)->first();

        if (!$product) {
            session()->flash('error', 'Barcode "' . $barcode . '" tidak ditemukan.');
            $this->barcode = '';
            return;
        }

        $this->addToCart($product->id);
        $this->barcode = '';
    }

    public function setBarcode($barcode)
    {
        $this->barcode = trim($barcode);
        $this->scanBarcode();
    }

    public function addToCart($id)
    {
        $product = Product::find($id);

        if (!$product) {
            session()->flash('error', 'Produk tidak ditemukan.');
            return;
        }

        if ($product->stock <= 0) {
            session()->flash('error', 'Stok ' . $product->name . ' habis.');
            return;
        }

        foreach ($this->cart as $key => $item) {
            if ((int) $item['id'] === (int) $product->id) {
                if ($this->cart[$key]['qty'] >= $product->stock) {
                    session()->flash('error', 'Stok ' . $product->name . ' tidak mencukupi.');
                    return;
                }

                $this->cart[$key]['qty']++;
                return;
            }
        }

        $this->cart[] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->selling_price,
            'qty' => 1,
        ];
    }

    public function increaseQty($index)
    {
        if (!isset($this->cart[$index])) {
            return;
        }

        $product = Product::find($this->cart[$index]['id']);

        if (!$product) {
            return;
        }

        if ($this->cart[$index]['qty'] < $product->stock) {
            $this->cart[$index]['qty']++;
        } else {
            session()->flash('error', 'Stok tidak mencukupi.');
        }
    }

    public function decreaseQty($index)
    {
        if (!isset($this->cart[$index])) {
            return;
        }

        if ($this->cart[$index]['qty'] > 1) {
            $this->cart[$index]['qty']--;
        } else {
            $this->removeCart($index);
        }
    }

    public function removeCart($index)
    {
        if (!isset($this->cart[$index])) {
            return;
        }

        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function getTotalProperty()
    {
        return collect($this->cart)->sum(function ($item) {
            return (float) $item['price'] * (int) $item['qty'];
        });
    }

    public function getChangeProperty()
    {
        return max(0, (float) $this->paid - (float) $this->total);
    }

    public function getProductsProperty()
    {
        return Product::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('barcode', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->get();
    }

    public function getSalesProperty()
    {
        return Sale::with('user')
            ->when($this->searchInvoice, function ($query) {
                $query->where('invoice', 'like', '%' . $this->searchInvoice . '%');
            })
            ->latest()
            ->paginate(10);
    }

    public function checkout()
    {
        if (count($this->cart) === 0) {
            session()->flash('error', 'Keranjang masih kosong.');
            return;
        }

        $paid = (float) $this->paid;
        $total = (float) $this->total;

        if ($paid < $total) {
            session()->flash('error', 'Uang pembayaran kurang.');
            return;
        }

        DB::beginTransaction();

        try {
            foreach ($this->cart as $item) {
                $product = Product::whereKey($item['id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw new \Exception('Produk tidak ditemukan.');
                }

                if ($product->stock < $item['qty']) {
                    throw new \Exception(
                        'Stok produk "' . $product->name . '" tidak mencukupi.'
                    );
                }
            }

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'invoice' => 'INV-' . date('YmdHis') . rand(100, 999),
                'total' => $total,
                'paid' => $paid,
                'change' => $paid - $total,
            ]);

            foreach ($this->cart as $item) {
                $product = Product::findOrFail($item['id']);

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'purchase_price' => $product->purchase_price,
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                $product->decrement('stock', $item['qty']);
            }

            DB::commit();

            $invoice = $sale->invoice;

            $this->cart = [];
            $this->paid = 0;
            $this->barcode = '';
            $this->search = '';

            session()->flash('success', 'Transaksi ' . $invoice . ' berhasil disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            session()->flash('error', $e->getMessage());
        }
    }
}
