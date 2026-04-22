<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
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

  public function mount()
  {
    // Pastikan hanya role Kasir
    /** @var \App\Models\User|null $user */
    $user = Auth::user();
    if (!$user || !($user instanceof \App\Models\User) || !$user->isKasir()) {
      abort(403); // Forbidden jika bukan kasir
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

  public function addToCart($productId)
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

  public function updateQuantity($productId, $quantity)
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

  public function removeFromCart($productId)
  {
    unset($this->cart[$productId]);
    $this->toast('success', 'Item dihapus dari keranjang.');
  }

  public function clearCart()
  {
    $this->cart = [];
    $this->customer_name = '';
    $this->payment_amount = 0;
    $this->toast('success', 'Keranjang dikosongkan.');
  }

  public function getSubtotalProperty()
  {
    return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
  }

  public function getChangeProperty()
  {
    return max(0, $this->payment_amount - $this->subtotal);
  }

  public function openCheckout()
  {
    if (empty($this->cart)) {
      $this->toast('warning', 'Tambahkan produk terlebih dahulu.');
      return;
    }
    $this->showCheckoutModal = true;
    $this->payment_amount = $this->subtotal;
  }

  public function processCheckout()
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
