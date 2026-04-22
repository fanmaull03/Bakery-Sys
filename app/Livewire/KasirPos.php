<?php

namespace App\Livewire;

// DEPRECATED: Diganti oleh Filament Page `App\Filament\Pages\KasirPOS`.
// Pertahankan sementara untuk fallback / referensi.

use Livewire\Component;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KasirPos extends Component
{
  public $cart = [];
  public $search = '';
  public $customer_name = '';
  public $payment_amount = 0;
  public $showCheckoutModal = false;

  public function mount(): void
  {
    // Pastikan hanya role Kasir
    /** @var \App\Models\User|null $user */
    $user = Auth::user();
    if (!$user || !$user->isKasir()) {
      abort(403);
    }
    $this->cart = [];
  }

  public function getProductsProperty()
  {
    return Product::where('stock', '>', 0)
      ->when($this->search, function ($query) {
        $query->where(function ($q) {
          $q->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('sku', 'like', '%' . $this->search . '%');
        });
      })
      ->orderBy('name')
      ->get();
  }

  private function toast(string $type, string $message): void
  {
    $this->dispatchBrowserEvent('kasir-toast', ['type' => $type, 'message' => $message]);
  }

  public function addToCart($productId): void
  {
    $product = Product::find($productId);
    if (!$product || $product->stock <= 0) {
      $this->toast('danger', 'Produk tidak tersedia atau stok habis.');
      return;
    }
    if (isset($this->cart[$productId])) {
      if ($this->cart[$productId]['quantity'] >= $product->stock) {
        $this->toast('warning', 'Stok produk hanya tersedia ' . $product->stock . ' unit.');
        return;
      }
      $this->cart[$productId]['quantity']++;
    } else {
      $this->cart[$productId] = [
        'id' => $product->id,
        'name' => $product->name,
        'price' => $product->price,
        'quantity' => 1,
        'stock' => $product->stock,
      ];
    }
    $this->toast('success', $product->name . ' ditambahkan ke keranjang.');
  }

  public function updateQuantity($productId, $quantity): void
  {
    if ($quantity <= 0) {
      unset($this->cart[$productId]);
      return;
    }
    $product = Product::find($productId);
    if ($quantity > $product->stock) {
      $this->toast('warning', 'Stok produk hanya tersedia ' . $product->stock . ' unit.');
      return;
    }
    $this->cart[$productId]['quantity'] = $quantity;
  }

  public function removeFromCart($productId): void
  {
    unset($this->cart[$productId]);
    $this->toast('success', 'Item dihapus dari keranjang.');
  }

  public function clearCart(): void
  {
    $this->cart = [];
    $this->customer_name = '';
    $this->payment_amount = 0;
    $this->toast('success', 'Keranjang dikosongkan.');
  }

  public function getSubtotalProperty(): int
  {
    return (int) collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
  }

  public function getChangeProperty(): int
  {
    return (int) max(0, $this->payment_amount - $this->subtotal);
  }

  public function openCheckout(): void
  {
    if (empty($this->cart)) {
      $this->toast('warning', 'Tambahkan produk terlebih dahulu.');
      return;
    }
    $this->showCheckoutModal = true;
    $this->payment_amount = $this->subtotal;
  }

  public function processCheckout(): void
  {
    if (empty($this->cart)) {
      $this->toast('danger', 'Keranjang kosong.');
      return;
    }
    if ($this->payment_amount < $this->subtotal) {
      $this->toast('danger', 'Jumlah pembayaran kurang. Minimal Rp ' . number_format($this->subtotal, 0, ',', '.'));
      return;
    }
    DB::beginTransaction();
    try {
      $sale = Sale::create([
        'customer_name' => $this->customer_name ?: 'Walk-in Customer',
        'total_amount' => $this->subtotal,
        'payment_amount' => $this->payment_amount,
        'change_amount' => $this->change,
        'status' => 'completed',
        'user_id' => Auth::id(),
      ]);
      foreach ($this->cart as $item) {
        SaleItem::create([
          'sale_id' => $sale->id,
          'product_id' => $item['id'],
          'quantity' => $item['quantity'],
          'price' => $item['price'],
          'subtotal' => $item['price'] * $item['quantity'],
        ]);
      }
      DB::commit();
      $this->toast('success', 'Transaksi Berhasil! Total: Rp ' . number_format($this->subtotal, 0, ',', '.') . ' | Kembalian: Rp ' . number_format($this->change, 0, ',', '.'));
      $this->clearCart();
      $this->showCheckoutModal = false;
    } catch (\Exception $e) {
      DB::rollBack();
      $this->toast('danger', 'Transaksi Gagal: ' . $e->getMessage());
    }
  }

  public function render()
  {
    return view('kasir.pos');
  }
}
